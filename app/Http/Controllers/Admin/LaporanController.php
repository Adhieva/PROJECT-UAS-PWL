<?php

namespace App\Http\Controllers\Admin;

use App\Exports\LaporanExport;
use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use App\Models\Transaksi;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public const PERIODE = [
        'hari'   => 'Hari ini',
        'minggu' => 'Minggu ini',
        'bulan'  => 'Bulan ini',
        'semua'  => 'Semua',
    ];

    public function index(Request $request)
    {
        $periode = $this->periode($request);

        // Ringkasan tetap: hari ini, minggu ini, bulan ini
        $ringkasan = collect(['hari', 'minggu', 'bulan'])->mapWithKeys(fn ($p) => [$p => [
            'label'  => self::PERIODE[$p],
            'total'  => (int) $this->terapkan(Transaksi::query(), $p)->sum('total'),
            'jumlah' => $this->terapkan(Transaksi::query(), $p)->count(),
        ]]);

        // Grafik penjualan per hari (mengikuti periode yang dipilih)
        $harian = $this->terapkan(Transaksi::query(), $periode)
            ->selectRaw('tanggal, SUM(total) as jumlah')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get()
            ->map(fn ($r) => [
                'label' => Carbon::parse($r->tanggal)->format('d/m'),
                'total' => (int) $r->jumlah,
            ]);

        return view('admin.laporan', [
            'periode'         => $periode,
            'daftarPeriode'   => self::PERIODE,
            'ringkasan'       => $ringkasan,
            'totalPenjualan'  => (int) $this->terapkan(Transaksi::query(), $periode)->sum('total'),
            'jumlahTransaksi' => $this->terapkan(Transaksi::query(), $periode)->count(),
            'totalCash'       => (int) $this->terapkan(Transaksi::query(), $periode)->where('metode', 'Cash')->sum('total'),
            'harian'          => $harian,
            'produkTerjual'   => $this->produkTerjual($periode),
            'transaksi'       => $this->terapkan(Transaksi::query(), $periode)
                ->orderByDesc('tanggal')->orderByDesc('jam')->orderByDesc('id')
                ->simplePaginate(15)->withQueryString(),
        ]);
    }

    public function exportPdf(Request $request)
    {
        $periode = $this->periode($request);

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');

        $pdf = new Dompdf($options);
        $pdf->loadHtml(view('admin.laporan-pdf', $this->dataLaporan($periode))->render());
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        return response($pdf->output(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="laporan-penjualan-'.$periode.'.pdf"',
        ]);
    }

    public function exportExcel(Request $request)
    {
        $periode = $this->periode($request);

        return Excel::download(
            new LaporanExport($this->dataLaporan($periode)),
            "laporan-penjualan-{$periode}.xlsx"
        );
    }

    private function dataLaporan(string $periode): array
    {
        $transaksi = $this->terapkan(Transaksi::query(), $periode)
            ->orderByDesc('tanggal')->orderByDesc('jam')->orderByDesc('id')
            ->get();

        return [
            'periodeLabel'    => self::PERIODE[$periode],
            'transaksi'       => $transaksi,
            'detail'          => DetailTransaksi::whereIn('transaksi_id', $transaksi->pluck('id'))->get()->groupBy('transaksi_id'),
            'produkTerjual'   => $this->produkTerjual($periode),
            'totalPenjualan'  => (int) $transaksi->sum('total'),
            'jumlahTransaksi' => $transaksi->count(),
            'totalCash'       => (int) $transaksi->where('metode', 'Cash')->sum('total'),
        ];
    }

    private function produkTerjual(string $periode)
    {
        return $this->terapkan(
            DetailTransaksi::query()
                ->join('transaksi', 'transaksi.id', '=', 'detail_transaksi.transaksi_id'),
            $periode,
            'transaksi.tanggal'
        )
            ->selectRaw('detail_transaksi.nama, detail_transaksi.satuan, SUM(detail_transaksi.qty) as total_qty, SUM(detail_transaksi.harga * detail_transaksi.qty) as pendapatan')
            ->groupBy('detail_transaksi.nama', 'detail_transaksi.satuan')
            ->orderByDesc('total_qty')
            ->get();
    }

    private function periode(Request $request): string
    {
        $p = $request->query('periode', 'hari');

        return array_key_exists($p, self::PERIODE) ? $p : 'hari';
    }

    private function terapkan($query, string $periode, string $kolom = 'tanggal')
    {
        $rentang = match ($periode) {
            'hari'   => [today()->toDateString(), today()->toDateString()],
            'minggu' => [now()->startOfWeek()->toDateString(), now()->endOfWeek()->toDateString()],
            'bulan'  => [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()],
            default  => null,
        };

        return $rentang ? $query->whereBetween($kolom, $rentang) : $query;
    }
}