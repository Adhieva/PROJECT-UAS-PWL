{{-- Daftar riwayat transaksi. Variabel: $sales (paginator), $q, optional $showMethod, $method --}}
<div class="flex flex-wrap items-center gap-2.5">
    <x-kotak-cari :q="$q" placeholder="Cari nomor transaksi, kasir, atau metode..." />
    @if ($showMethod ?? false)
        <form method="GET">
            <input type="hidden" name="q" value="{{ $q }}">
            <select name="method" class="field" onchange="this.form.submit()" aria-label="Metode">
                @foreach (['Semua', 'Cash'] as $opt)
                    <option @selected(($method ?? 'Semua') === $opt)>{{ $opt }}</option>
                @endforeach
            </select>
        </form>
    @endif
</div>

<section class="glass">
    <h2 class="px-[18px] pb-1 pt-4">Riwayat transaksi</h2>
    @forelse ($sales as $sale)
        <div class="list-row">
            <div class="min-w-[220px] flex-1">
                <b>{{ $sale->kode }}</b>
                <div class="text-muted">{{ $sale->tanggal->format('Y-m-d') }} {{ $sale->jam }} · Kasir {{ $sale->kasir }}</div>
            </div>
            <span class="tag">{{ $sale->metode }}</span>
            <b>{{ rupiah($sale->total) }}</b>
            <a href="{{ route('receipt', $sale) }}" class="btn-outline">Lihat struk</a>
        </div>
    @empty
        <div class="list-row text-muted">Belum ada transaksi.</div>
    @endforelse
    {{ $sales->links('pagination.custom') }}
</section>