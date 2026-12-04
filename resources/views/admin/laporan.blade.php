@extends('layouts.app')
@section('title', 'Riwayat dan laporan')
@section('heading', 'Riwayat dan laporan')

@php
    $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.');
    $maks = max(1, $harian->max('total') ?? 1);
@endphp

@section('content')
    {{-- Ringkasan penjualan: hari ini, minggu ini, bulan ini --}}
    <div class="grid grid-cols-[repeat(auto-fill,minmax(min(100%,190px),1fr))] gap-3.5">
        @foreach ($ringkasan as $r)
            <div class="glass stat">
                <span class="text-muted">Penjualan {{ strtolower($r['label']) }}</span>
                <b class="text-[22px] font-extrabold">{{ $rp($r['total']) }}</b>
                <span class="text-muted">{{ $r['jumlah'] }} transaksi</span>
            </div>
        @endforeach
    </div>

    {{-- Pilih periode untuk grafik, produk terjual, dan riwayat --}}
    <div class="flex flex-wrap items-center gap-2.5">
        @foreach ($daftarPeriode as $key => $label)
            <a href="{{ route('admin.laporan.index', ['periode' => $key]) }}" @class(['btn' => $periode === $key, 'btn-outline' => $periode !== $key])>{{ $label }}</a>
        @endforeach
        <span class="flex-1"></span>
        <a href="{{ route('admin.laporan.pdf', ['periode' => $periode]) }}" class="btn">Export PDF</a>
        <a href="{{ route('admin.laporan.excel', ['periode' => $periode]) }}" class="btn">Export Excel</a>
    </div>

    <div class="grid grid-cols-[repeat(auto-fill,minmax(min(100%,190px),1fr))] gap-3.5">
        @foreach ([['Total penjualan', $rp($totalPenjualan)], ['Jumlah transaksi', $jumlahTransaksi], ['Cash', $rp($totalCash)]] as [$label, $nilai])
            <div class="glass stat">
                <span class="text-muted">{{ $label }}</span>
                <b class="text-[22px] font-extrabold">{{ $nilai }}</b>
            </div>
        @endforeach
    </div>

    {{-- Grafik penjualan per hari --}}
    <section class="glass pad">
        <h2>Penjualan per hari</h2>
        @forelse ($harian as $baris)
            <div class="flex items-center gap-2.5">
                <span class="w-12 flex-none">{{ $baris['label'] }}</span>
                <div class="h-3.5 flex-1 rounded-lg bg-soft">
                    <div class="h-full rounded-lg bg-accent" style="width: {{ round($baris['total'] / $maks * 100) }}%"></div>
                </div>
                <b class="min-w-[88px] text-right">{{ $rp($baris['total']) }}</b>
            </div>
        @empty
            <p class="text-muted">Belum ada data penjualan.</p>
        @endforelse
    </section>

    {{-- Produk terjual --}}
    <section class="glass">
        <h2 class="px-[18px] pb-1 pt-4">Produk terjual ({{ strtolower($daftarPeriode[$periode]) }})</h2>
        @forelse ($produkTerjual as $p)
            <div class="list-row">
                <div class="min-w-[220px] flex-1"><b>{{ $p->nama }}</b></div>
                <span class="tag">{{ $p->total_qty }} {{ $p->satuan ?? 'pcs' }}</span>
                <b>{{ $rp($p->pendapatan) }}</b>
            </div>
        @empty
            <div class="list-row text-muted">Belum ada produk terjual.</div>
        @endforelse
    </section>

    {{-- Riwayat transaksi --}}
    <section class="glass">
        <h2 class="px-[18px] pb-1 pt-4">Riwayat transaksi</h2>
        @forelse ($transaksi as $t)
            <div class="list-row">
                <div class="min-w-[220px] flex-1">
                    <b>{{ $t->kode }}</b>
                    <div class="text-muted">{{ $t->tanggal }} {{ $t->jam }} · Kasir {{ $t->kasir }}</div>
                </div>
                <span class="tag">{{ $t->metode }}</span>
                <b>{{ $rp($t->total) }}</b>
            </div>
        @empty
            <div class="list-row text-muted">Belum ada transaksi.</div>
        @endforelse
        {{ $transaksi->links('pagination.custom') }}
    </section>
@endsection