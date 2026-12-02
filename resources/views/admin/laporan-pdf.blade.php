<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0C1B33; }
        h1 { font-size: 18px; margin: 0 0 2px; }
        h2 { font-size: 13px; margin: 18px 0 6px; }
        .muted { color: #55627A; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #16294A; color: #fff; text-align: left; padding: 6px; }
        td { padding: 6px; border-bottom: 1px solid #d5dbe6; vertical-align: top; }
        .r { text-align: right; }
        tfoot td { font-weight: bold; border-top: 2px solid #16294A; }
    </style>
</head>
<body>
    <h1>Fotokopi Cahaya Surya</h1>
    <div class="muted">Laporan penjualan &ndash; {{ $periodeLabel }} &middot; dicetak {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <tr><td>Total penjualan</td><td class="r"><b>Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</b></td></tr>
        <tr><td>Jumlah transaksi</td><td class="r">{{ $jumlahTransaksi }}</td></tr>
        <tr><td>Cash</td><td class="r">Rp {{ number_format($totalCash, 0, ',', '.') }}</td></tr>
    </table>

    <h2>Produk terjual</h2>
    <table>
        <thead>
            <tr><th>Nama</th><th class="r">Jumlah terjual</th><th class="r">Pendapatan</th></tr>
        </thead>
        <tbody>
            @forelse ($produkTerjual as $p)
                <tr>
                    <td>{{ $p->nama }}</td>
                    <td class="r">{{ $p->total_qty }} {{ $p->satuan ?? 'pcs' }}</td>
                    <td class="r">Rp {{ number_format($p->pendapatan, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3">Belum ada produk terjual.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Riwayat transaksi</h2>
    <table>
        <thead>
            <tr><th>Kode</th><th>Tanggal</th><th>Kasir</th><th>Item</th><th class="r">Total</th></tr>
        </thead>
        <tbody>
            @forelse ($transaksi as $t)
                <tr>
                    <td>{{ $t->kode }}</td>
                    <td>{{ $t->tanggal }} {{ $t->jam }}</td>
                    <td>{{ $t->kasir }}</td>
                    <td>{{ $detail->get($t->id, collect())->map(fn ($i) => $i->nama.' x'.$i->qty)->implode(', ') }}</td>
                    <td class="r">Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada transaksi.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr><td colspan="4">Total ({{ $jumlahTransaksi }} transaksi)</td><td class="r">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</td></tr>
        </tfoot>
    </table>
</body>
</html>