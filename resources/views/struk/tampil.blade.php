@extends('layouts.app')
@section('title', 'Struk '.$transaksi->kode)
@section('heading', 'Struk')

@section('content')
    <section data-struk class="struk glass pad mx-auto w-full max-w-md">
        <div class="text-center">
            <b class="text-lg">Fotokopi Cahaya Surya</b>
            <div class="text-muted">{{ $transaksi->kode }}</div>
            <div class="text-muted">{{ $transaksi->tanggal->format('d/m/Y') }} {{ $transaksi->jam }} · Kasir {{ $transaksi->kasir }}</div>
        </div>

        <div class="mt-3">
            @foreach ($transaksi->detail as $d)
                <div class="list-row">
                    <div class="min-w-0 flex-1">
                        <b>{{ $d->nama }}</b>
                        <div class="text-muted">{{ $d->qty }} {{ $d->satuan ?? 'pcs' }} × {{ rupiah($d->harga) }}</div>
                    </div>
                    <b>{{ rupiah($d->harga * $d->qty) }}</b>
                </div>
            @endforeach
        </div>

        <div class="mt-3 flex flex-col gap-1">
            <div class="flex items-center justify-between"><span>Total</span><b>{{ rupiah($transaksi->total) }}</b></div>
            <div class="flex items-center justify-between"><span>{{ $transaksi->metode }}</span><span>{{ rupiah($transaksi->dibayar) }}</span></div>
            <div class="flex items-center justify-between"><span>Kembalian</span><b>{{ rupiah($transaksi->dibayar - $transaksi->total) }}</b></div>
        </div>

        <p class="mt-3 text-center text-muted">Terima kasih sudah berbelanja.</p>

        <div class="mt-3 flex flex-wrap justify-center gap-2.5 print:hidden">
            <button type="button" class="btn" onclick="window.print()">Cetak</button>
            @if (auth()->user()->usertype === 'kasir')
                <a href="{{ route('kasir.katalog') }}" class="btn-outline">Transaksi baru</a>
                <a href="{{ route('kasir.history') }}" class="btn-outline">Riwayat</a>
            @endif
        </div>
    </section>
@endsection