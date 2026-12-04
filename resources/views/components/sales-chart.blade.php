@props(['data', 'title' => 'Penjualan per hari'])
@php $max = max(1, collect($data)->max('total') ?? 1); @endphp
<section class="glass pad">
    <h2>{{ $title }}</h2>
    @forelse ($data as $row)
        <div class="flex items-center gap-2.5">
            <span class="w-12 flex-none">{{ $row['label'] }}</span>
            <div class="h-3.5 flex-1 rounded-lg bg-soft">
                <div class="bar-fill h-full rounded-lg bg-linear-to-r from-accent to-navon" style="width: {{ round($row['total'] / $max * 100) }}%"></div>
            </div>
            <b class="min-w-[88px] text-right">{{ rupiah($row['total']) }}</b>
        </div>
    @empty
        <x-kosong jenis="receipt" judul="Belum ada data penjualan." />
    @endforelse
</section>