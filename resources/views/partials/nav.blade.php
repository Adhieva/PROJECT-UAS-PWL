@php
    $menu = (auth()->user()?->usertype ?? 'admin') === 'admin'
        ? [
            ['Dashboard', 'admin.dashboard', 'home', 'admin.dashboard'],
            ['Produk', 'admin.products.index', 'box', 'admin.products.*'],
            ['Layanan', 'admin.services.index', 'print', 'admin.services.*'],
            ['Kasir', 'admin.kasirs.index', 'users', 'admin.kasirs.*'],
            ['Laporan', 'admin.Laporan.index', 'chart', 'admin.Laporan.*'],
        ]
        : [
            ['Katalog', 'kasir.catalog', 'bag', 'kasir.catalog'],
            ['Transaksi', 'kasir.cart.index', 'cart', 'kasir.cart.*'],
            ['Riwayat', 'kasir.history', 'clock', 'kasir.history'],
        ];
@endphp
@foreach ($menu as [$label, $route, $icon, $pattern])
    <a href="{{ route($route) }}" @class([
        'inline-flex cursor-pointer items-center font-semibold no-underline',
        'min-h-11 gap-2 rounded-full px-4' => ! $mobile,
        'min-h-[52px] flex-1 flex-col justify-center gap-0.5 rounded-[20px] px-2.5 py-1.5 text-[11px]' => $mobile,
        'bg-btn text-btn-text' => request()->routeIs($pattern),
        'text-ink' => ! request()->routeIs($pattern),
    ])>
        <x-icon :name="$icon" />
        <span>{{ $label }}</span>
    </a>
@endforeach
