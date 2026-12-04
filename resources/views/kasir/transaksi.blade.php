@extends('layouts.app')
@section('title', 'Transaksi')
@section('heading', 'Transaksi')

@section('content')
    <div class="flex flex-wrap items-start gap-2.5">
        {{-- Keranjang --}}
        <section class="glass min-w-0 flex-[2_1_360px]">
            <h2 class="px-[18px] pb-1 pt-4">Keranjang</h2>
            @forelse ($items as $c)
                <div class="list-row row-hover">
                    <div class="min-w-[140px] flex-1">
                        <b>{{ $c->nama }}</b>
                        <div class="text-muted">{{ rupiah($c->harga) }} / {{ $c->satuan ?? 'pcs' }}</div>
                    </div>

                    <form method="POST" action="{{ route('kasir.cart.update', $c) }}" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <button type="submit" name="op" value="dec" class="btn-outline !w-11 !px-0" aria-label="Kurangi">−</button>
                        <input type="number" name="qty" min="1" value="{{ $c->qty }}" onchange="this.form.submit()" class="field w-[70px] text-center" aria-label="Jumlah">
                        <button type="submit" name="op" value="inc" class="btn-outline !w-11 !px-0" aria-label="Tambah">+</button>
                    </form>

                    <b class="min-w-[88px] text-right">{{ rupiah($c->harga * $c->qty) }}</b>

                    <form method="POST" action="{{ route('kasir.cart.remove', $c) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </div>
            @empty
                <x-kosong jenis="cart" judul="Keranjang kosong." teks="Tambahkan item dari katalog." />
            @endforelse
            <div class="list-row">
                <a href="{{ route('kasir.katalog') }}" class="btn-outline">Tambah item</a>
            </div>
        </section>

        {{-- Pembayaran --}}
        <form method="POST" action="{{ route('kasir.cart.checkout') }}" data-bayar class="glass pad min-w-0 flex-[1_1_280px]"
              x-data="{ total: {{ (int) $total }}, paid: '{{ old('paid') }}', get diff() { return (Number(this.paid) || 0) - this.total; } }">
            @csrf
            <h2>Pembayaran</h2>
            <div class="flex items-center justify-between">
                <span>Total</span>
                <b class="text-[28px]">{{ rupiah($total) }}</b>
            </div>
            <div class="flex">
                <span class="btn flex-1">Cash</span>
            </div>
            <label class="label">Uang diterima (Rp)
                <input type="number" name="paid" min="0" x-model="paid" class="field">
            </label>
            <button type="button" class="btn-outline" @click="paid = total">Uang pas</button>
            <div class="flex items-center justify-between">
                <span x-text="diff < 0 ? 'Kurang' : 'Kembalian'"></span>
                <b x-text="rp(Math.abs(diff))"></b>
            </div>
            <button type="submit" class="btn min-h-12">Proses pembayaran</button>
        </form>
    </div>
@endsection