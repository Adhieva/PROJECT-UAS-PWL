@extends('layouts.app')
@section('title', 'Katalog')
@section('heading', 'Katalog')

@section('content')
    <div class="flex flex-wrap items-center gap-2.5">
        <x-search-box :q="$q" placeholder="Cari produk atau layanan..." :hidden="['tab' => $tab]" />
        <a href="{{ route('kasir.cart.index') }}" class="btn"><x-icon name="cart" /> {{ $cartCount }} · {{ rupiah($cartTotal) }}</a>
    </div>

    <div class="flex flex-wrap items-center gap-2.5">
        <a href="{{ route('kasir.katalog', ['tab' => 'p', 'q' => $q]) }}" @class(['btn' => $tab === 'p', 'btn-outline' => $tab !== 'p'])>Produk</a>
        <a href="{{ route('kasir.katalog', ['tab' => 's', 'q' => $q]) }}" @class(['btn' => $tab === 's', 'btn-outline' => $tab !== 's'])>Layanan fotokopi</a>
    </div>

    <div class="cards grid grid-cols-[repeat(auto-fill,minmax(min(100%,190px),1fr))] items-stretch gap-3.5">
        @if ($tab === 's')
            @forelse ($services as $s)
                <form method="POST" action="{{ route('kasir.cart.add') }}" class="glass pc lift flex h-full flex-col gap-2 p-3.5"
                      x-data="{ qty: 1, price: {{ $s->price }} }">
                    @csrf
                    <input type="hidden" name="kind" value="s">
                    <input type="hidden" name="id" value="{{ $s->id }}">
                    <span class="sv grid h-[120px] w-full place-items-center rounded-[14px] bg-soft"><x-ilustrasi-layanan :nama="$s->name" /></span>
                    <b class="min-h-[2.9em]">{{ $s->name }}</b>
                    <b class="text-accent">{{ rupiah($s->price) }}/{{ $s->unit }}</b>
                    <label class="label">Jumlah {{ $s->unit }}
                        <input type="number" name="qty" min="1" x-model="qty" class="field">
                    </label>
                    <div>Subtotal: <b x-text="rp(Math.max(0, Math.floor(Number(qty) || 0)) * price)"></b></div>
                    <button type="submit" class="btn mt-auto" aria-label="Tambah ke keranjang">+ <x-icon name="cart" /></button>
                </form>
            @empty
                <x-kosong judul="Layanan tidak ditemukan." teks="Coba kata kunci lain." />
            @endforelse
        @else
            @forelse ($products as $p)
                <form method="POST" action="{{ route('kasir.cart.add') }}" class="glass pc lift flex h-full flex-col gap-2 p-3.5">
                    @csrf
                    <input type="hidden" name="kind" value="p">
                    <input type="hidden" name="id" value="{{ $p->id }}">
                    <x-thumb :product="$p" :large="true" />
                    <span class="text-muted">{{ $p->category?->name ?? '-' }}</span>
                    <b class="min-h-[2.9em]">{{ $p->name }}</b>
                    <b class="text-[17px]">{{ rupiah($p->price) }}</b>
                    <span class="text-muted">Stok: {{ $p->stock }}</span>
                    <button type="submit" class="btn mt-auto" aria-label="Tambah ke keranjang" @disabled($p->stock < 1)>
                        @if ($p->stock < 1) Habis @else + <x-icon name="cart" /> @endif
                    </button>
                </form>
            @empty
                <x-kosong judul="Produk tidak ditemukan." teks="Coba kata kunci lain." />
            @endforelse
        @endif
    </div>
@endsection
