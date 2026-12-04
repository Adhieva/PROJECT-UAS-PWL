@extends('layouts.app')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    @php
        $h = now()->hour;
        $salam = $h < 11 ? 'pagi' : ($h < 15 ? 'siang' : ($h < 18 ? 'sore' : 'malam'));
    @endphp

    <div class="hero flex flex-wrap items-end justify-between gap-[18px] rounded-[28px] bg-linear-to-br from-navon to-nav p-[26px] text-white shadow-glass">
        <x-hero-art :waktu="$salam" />
        <div>
            <small class="tg opacity-80"><x-ikon-waktu :waktu="$salam" /><span>Selamat {{ $salam }}, {{ auth()->user()->name }}</span></small>
            <div>Penjualan hari ini</div>
            <div class="cu text-[30px] font-extrabold tracking-tight md:text-[38px]">{{ rupiah($todayTotal) }}</div>
        </div>
        <span class="rounded-full bg-white/15 px-3.5 py-2 font-semibold">{{ $todayCount }} transaksi hari ini</span>
    </div>

    <div class="cards grid grid-cols-[repeat(auto-fill,minmax(min(100%,190px),1fr))] gap-3.5">
        <x-stat label="Jumlah produk" :nilai="$productCount" ikon="box" />
        <x-stat label="Layanan fotokopi" :nilai="$serviceCount" ikon="print" warna="hijau" />
        <x-stat label="Kasir aktif" :nilai="$cashierCount" ikon="users" warna="oranye" />
    </div>

    <x-sales-chart :data="$daily" title="Penjualan 7 hari terakhir" />
@endsection