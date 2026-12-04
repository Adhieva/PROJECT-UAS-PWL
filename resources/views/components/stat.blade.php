@props(['label', 'nilai', 'ikon' => 'chart', 'warna' => 'biru', 'ket' => null])
@php
    [$c1, $c2] = [
        'biru' => ['#8FB4E3', '#2C4A7C'], 'hijau' => ['#6FD3C0', '#1E8E7F'], 'oranye' => ['#F6B97A', '#D9742B'],
        'ungu' => ['#C9A6F0', '#6E3FB5'], 'daun' => ['#7FD6A2', '#1F8F57'],
    ][$warna];
@endphp
<div class="glass stat st lift">
    <span class="sti" style="--c1:{{ $c1 }};--c2:{{ $c2 }}"><x-icon :name="$ikon" /></span>
    <span class="text-muted">{{ $label }}</span>
    <b class="cu text-[22px] font-extrabold">{{ $nilai }}</b>
    @if ($ket)<span class="text-muted">{{ $ket }}</span>@endif
</div>
