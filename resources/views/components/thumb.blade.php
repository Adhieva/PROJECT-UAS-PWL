@props(['product', 'large' => false])
<span @class([
    'grid place-items-center overflow-hidden bg-soft text-center text-[10px]',
    'size-[52px] rounded-[14px]' => ! $large,
    'h-[120px] w-full rounded-[14px]' => $large,
])>
    @if ($product->image_url)
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" @class(['h-full w-full', 'object-cover' => ! $large, 'object-contain' => $large])>
    @else
        <x-ilustrasi :nama="$product->name ?? $product->nama_produk ?? ''" :kategori="$product->category?->name ?? $product->category?->nama_kategori ?? ''" />
    @endif
</span>
