@props(['name'])
@php
    $paths = [
        'home' => 'M3 11l9-8 9 8M5 10v10h14V10',
        'box' => 'M21 8l-9-5-9 5v8l9 5 9-5zM3 8l9 5 9-5M12 13v8',
        'print' => 'M6 9V3h12v6M6 18H4v-7h16v7h-2M7 14h10v7H7z',
        'users' => 'M16 20v-2a4 4 0 00-4-4H7a4 4 0 00-4 4v2M9.5 10a3.5 3.5 0 100-7 3.5 3.5 0 000 7M21 20v-2a4 4 0 00-3-3.9M16 3.1a3.5 3.5 0 010 6.8',
        'chart' => 'M4 20V10M10 20V4M16 20v-7M22 20H2',
        'bag' => 'M5 8h14l-1 12H6zM9 8V6a3 3 0 016 0v2',
        'cart' => 'M3 4h2l2.5 11h10L20 7H6M9 20h.01M17 20h.01',
        'clock' => 'M12 21a9 9 0 100-18 9 9 0 000 18M12 7v5l3 2',
        'check' => 'M5 12.5l4.5 4.5L19 7.5',
        'trash' => 'M4 7h16M10 11v6M14 11v6M6 7l1 13h10l1-13M9 7V4h6v3',
        'out' => 'M9 21H5V3h4M16 17l5-5-5-5M21 12H9',
        'moon' => 'M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z',
        'cash' => 'M3 7h18v11H3zM12 15a2.5 2.5 0 100-5 2.5 2.5 0 000 5M6 10v.01M18 15v.01',
        'search' => 'M11 19a8 8 0 100-16 8 8 0 000 16M21 21l-4.3-4.3',
    ];
@endphp
<svg viewBox="0 0 24 24" {{ $attributes->merge(['class' => 'size-5 flex-none fill-none stroke-current', 'stroke-width' => '1.8', 'stroke-linecap' => 'round', 'stroke-linejoin' => 'round']) }}><path pathLength="1" d="{{ $paths[$name] ?? '' }}"/></svg>
