{{-- Daftar riwayat transaksi. Variabel: $sales (paginator), $q --}}
<div class="flex flex-wrap items-center gap-2.5">
    <x-search-box :q="$q" placeholder="Cari nomor transaksi, kasir, atau metode..." />
</div>

<section class="glass">
    <h2 class="px-[18px] pb-1 pt-4">Riwayat transaksi</h2>
    @forelse ($sales as $sale)
        <div class="list-row row-hover">
            <div class="min-w-[220px] flex-1">
                <b>{{ $sale->kode }}</b>
                <div class="text-muted">{{ $sale->tanggal->format('Y-m-d') }} {{ $sale->jam }} · Kasir {{ $sale->kasir }}</div>
            </div>
            <span class="tag">{{ $sale->metode }}</span>
            <b>{{ rupiah($sale->total) }}</b>
            <a href="{{ route('receipt', $sale) }}" class="btn-outline">Lihat struk</a>
        </div>
    @empty
        <x-kosong jenis="receipt" judul="Belum ada transaksi." teks="Transaksi akan muncul di sini." />
    @endforelse
    {{ $sales->links('pagination.custom') }}
</section>