<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\DetailTransaksi;
use App\Models\Keranjang;
use App\Models\Layanan;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $items = Keranjang::where('user_id', $request->user()->id)
            ->orderBy('id')
            ->get();

        return view('kasir.transaksi', [
            'items' => $items,
            'total' => $items->sum(fn ($i) => $i->harga * $i->qty),
        ]);
    }

    public function update(Request $request, Keranjang $keranjang)
    {
        abort_unless($keranjang->user_id === $request->user()->id, 404);

        $qty = (int) $keranjang->qty;
        $op  = $request->input('op');

        if ($op === 'dec') {
            $qty--;
        } elseif ($op === 'inc') {
            $qty++;
        } else {
            $qty = (int) $request->input('qty', $qty);
        }

        $qty = max(1, $qty);

        // Jumlah produk tidak boleh melebihi stok.
        if ($keranjang->jenis === 'p') {
            $produk = Produk::find($keranjang->item_id);
            if ($produk) {
                $qty = min($qty, max(1, (int) $produk->stock));
            }
        }

        $keranjang->update(['qty' => $qty]);

        return back();
    }

    public function remove(Request $request, Keranjang $keranjang)
    {
        abort_unless($keranjang->user_id === $request->user()->id, 404);

        $keranjang->delete();

        return back()->with('toast', 'Dihapus dari keranjang');
    }

    public function checkout(Request $request)
    {
        $user  = $request->user();
        $items = Keranjang::where('user_id', $user->id)->orderBy('id')->get();

        if ($items->isEmpty()) {
            return back()->with('notice', 'Keranjang masih kosong.');
        }

        $dibayar = (int) $request->input('paid');

        try {
            $transaksi = DB::transaction(function () use ($items, $dibayar, $user) {
                $baris = [];
                $total = 0;

                foreach ($items as $item) {
                    // Harga selalu diambil dari database, bukan dari keranjang.
                    if ($item->jenis === 'p') {
                        $produk = Produk::lockForUpdate()->find($item->item_id);

                        if (! $produk) {
                            throw new RuntimeException("Produk {$item->nama} sudah tidak tersedia.");
                        }
                        if ($produk->stock < $item->qty) {
                            throw new RuntimeException("Stok {$produk->nama_produk} tidak cukup.");
                        }

                        $nama   = $produk->nama_produk;
                        $harga  = (int) $produk->harga;
                        $satuan = 'pcs';
                    } else {
                        $layanan = Layanan::find($item->item_id);

                        if (! $layanan) {
                            throw new RuntimeException("Layanan {$item->nama} sudah tidak tersedia.");
                        }

                        $produk = null;
                        $nama   = $layanan->nama_layanan;
                        $harga  = (int) $layanan->harga;
                        $satuan = $layanan->satuan;
                    }

                    $baris[] = [
                        'produk' => $produk,
                        'nama'   => $nama,
                        'harga'  => $harga,
                        'satuan' => $satuan,
                        'qty'    => (int) $item->qty,
                    ];
                    $total += $harga * (int) $item->qty;
                }

                if ($dibayar < $total) {
                    throw new RuntimeException('Uang diterima kurang dari total.');
                }

                $sekarang = now();

                $transaksi = Transaksi::create([
                    'kode'    => 'TMP',
                    'tanggal' => $sekarang->toDateString(),
                    'jam'     => $sekarang->format('H:i'),
                    'kasir'   => $user->name,
                    'metode'  => 'Cash',
                    'total'   => $total,
                    'dibayar' => $dibayar,
                ]);
                $transaksi->update(['kode' => 'TRX-'.str_pad((string) $transaksi->id, 3, '0', STR_PAD_LEFT)]);

                foreach ($baris as $b) {
                    DetailTransaksi::create([
                        'transaksi_id' => $transaksi->id,
                        'nama'         => $b['nama'],
                        'harga'        => $b['harga'],
                        'qty'          => $b['qty'],
                        'satuan'       => $b['satuan'],
                    ]);

                    if ($b['produk']) {
                        $b['produk']->decrement('stock', $b['qty']);
                    }
                }

                Keranjang::where('user_id', $user->id)->delete();

                return $transaksi;
            });
        } catch (RuntimeException $e) {
            return back()->with('notice', $e->getMessage());
        }

        return redirect()->route('receipt', $transaksi)->with('toast', 'Pembayaran berhasil');
    }
}