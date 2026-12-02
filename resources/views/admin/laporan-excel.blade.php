<table>
    <tr><td colspan="5"><b>Fotokopi Cahaya Surya</b></td></tr>
    <tr><td colspan="5">Laporan penjualan - {{ $periodeLabel }}</td></tr>
    <tr><td>Total penjualan</td><td>{{ $totalPenjualan }}</td></tr>
    <tr><td>Jumlah transaksi</td><td>{{ $jumlahTransaksi }}</td></tr>
    <tr><td>Cash</td><td>{{ $totalCash }}</td></tr>
    <tr><td></td></tr>

    <tr><td colspan="3"><b>Produk terjual</b></td></tr>
    <tr><th>Nama</th><th>Jumlah terjual</th><th>Satuan</th><th>Pendapatan</th></tr>
    @foreach ($produkTerjual as $p)
        <tr>
            <td>{{ $p->nama }}</td>
            <td>{{ $p->total_qty }}</td>
            <td>{{ $p->satuan ?? 'pcs' }}</td>
            <td>{{ $p->pendapatan }}</td>
        </tr>
    @endforeach
    <tr><td></td></tr>

    <tr><td colspan="5"><b>Riwayat transaksi</b></td></tr>
    <tr><th>Kode</th><th>Tanggal</th><th>Kasir</th><th>Item</th><th>Total</th></tr>
    @foreach ($transaksi as $t)
        <tr>
            <td>{{ $t->kode }}</td>
            <td>{{ $t->tanggal }} {{ $t->jam }}</td>
            <td>{{ $t->kasir }}</td>
            <td>{{ $detail->get($t->id, collect())->map(fn ($i) => $i->nama.' x'.$i->qty)->implode(', ') }}</td>
            <td>{{ $t->total }}</td>
        </tr>
    @endforeach
</table>