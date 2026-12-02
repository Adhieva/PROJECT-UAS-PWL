@extends('layouts.app')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    @php
        $h = now()->hour;
        $salam = $h < 11 ? 'pagi' : ($h < 15 ? 'siang' : ($h < 18 ? 'sore' : 'malam'));
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-[18px] rounded-[28px] bg-linear-to-br from-navon to-nav p-[26px] text-white shadow-glass">
        <div>
            <small class="opacity-80">Selamat {{ $salam }}, {{ auth()->user()->name }}</small>
            <div>Penjualan hari ini</div>
            <div class="text-[30px] font-extrabold tracking-tight md:text-[38px]">{{ rupiah($todayTotal) }}</div>
        </div>
        <span class="rounded-full bg-white/15 px-3.5 py-2 font-semibold">{{ $todayCount }} transaksi hari ini</span>
    </div>

    <div class="grid grid-cols-[repeat(auto-fill,minmax(min(100%,190px),1fr))] gap-3.5">
        @foreach ([['Jumlah produk', $productCount], ['Layanan fotokopi', $serviceCount], ['Kasir aktif', $cashierCount]] as [$label, $value])
            <div class="glass stat">
                <span class="text-muted">{{ $label }}</span>
                <b class="text-[22px] font-extrabold">{{ $value }}</b>
            </div>
        @endforeach
    </div>

    <x-sales-chart :data="$daily" title="Penjualan 7 hari terakhir" />
@endsection