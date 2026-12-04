@props(['nama' => ''])
@php
    $n = strtolower($nama);
    $jenis = preg_match('/warna|color/', $n) ? 'color' : (str_contains($n, 'f4') ? 'f4' : (preg_match('/jilid|bind/', $n) ? 'bind' : 'a4'));
@endphp
<svg class="il" viewBox="0 0 64 64" role="img" aria-label="{{ $nama }}">
@switch($jenis)
    @case('color')
        <circle cx="32" cy="33" r="27" fill="#DCE7F7"/><g class="ob"><rect x="25" y="16" width="26" height="34" rx="3" fill="#C9D6EA"/><g class="pg"><rect x="16" y="10" width="26" height="34" rx="3" fill="#fff" stroke="#B7C6DE" stroke-width="1.2"/><rect x="21" y="15" width="12" height="3" rx="1.5" fill="#2C4A7C"/><circle cx="25" cy="27" r="5" fill="#19B5E6" opacity=".85"/><circle cx="31" cy="27" r="5" fill="#E8458B" opacity=".85"/><circle cx="28" cy="32" r="5" fill="#F5C242" opacity=".85"/></g><rect class="beam ph" x="17" y="11" width="24" height="3" rx="1.5" fill="#8FB4E3" opacity=".9"/><rect x="36" y="37" width="18" height="10" rx="5" fill="#2C4A7C"/><text x="45" y="44.3" font-size="6.5" font-weight="800" fill="#fff" text-anchor="middle">A4</text></g>
        @break
    @case('f4')
        <circle cx="32" cy="33" r="27" fill="#DCE7F7"/><g class="ob"><rect x="25" y="14" width="26" height="40" rx="3" fill="#C9D6EA"/><g class="pg"><rect x="16" y="10" width="26" height="40" rx="3" fill="#fff" stroke="#B7C6DE" stroke-width="1.2"/><rect x="21" y="16" width="12" height="3" rx="1.5" fill="#2C4A7C"/><rect x="21" y="23" width="16" height="2" rx="1" fill="#C9D6EA"/><rect x="21" y="28" width="14" height="2" rx="1" fill="#C9D6EA"/><rect x="21" y="33" width="16" height="2" rx="1" fill="#C9D6EA"/><rect x="21" y="38" width="12" height="2" rx="1" fill="#C9D6EA"/></g><rect class="beam ph" x="17" y="11" width="24" height="3" rx="1.5" fill="#8FB4E3" opacity=".9"/><rect x="36" y="43" width="18" height="10" rx="5" fill="#2C4A7C"/><text x="45" y="50.3" font-size="6.5" font-weight="800" fill="#fff" text-anchor="middle">F4</text></g>
        @break
    @case('bind')
        <circle cx="32" cy="33" r="27" fill="#DCE7F7"/><g class="ob"><rect x="25" y="16" width="26" height="34" rx="3" fill="#C9D6EA"/><g class="pg"><rect x="16" y="10" width="26" height="34" rx="3" fill="#fff" stroke="#B7C6DE" stroke-width="1.2"/><rect x="21" y="16" width="12" height="3" rx="1.5" fill="#2C4A7C"/><rect x="21" y="23" width="16" height="2" rx="1" fill="#C9D6EA"/><rect x="21" y="28" width="14" height="2" rx="1" fill="#C9D6EA"/><rect x="21" y="33" width="16" height="2" rx="1" fill="#C9D6EA"/><g fill="#2C4A7C"><circle cx="16" cy="16" r="2.2"/><circle cx="16" cy="24" r="2.2"/><circle cx="16" cy="32" r="2.2"/><circle cx="16" cy="40" r="2.2"/></g></g><rect class="beam ph" x="17" y="11" width="24" height="3" rx="1.5" fill="#8FB4E3" opacity=".9"/><rect x="36" y="37" width="18" height="10" rx="5" fill="#2C4A7C"/><text x="45" y="44.3" font-size="6.5" font-weight="800" fill="#fff" text-anchor="middle">Jilid</text></g>
        @break
    @default
        <circle cx="32" cy="33" r="27" fill="#DCE7F7"/><g class="ob"><rect x="25" y="16" width="26" height="34" rx="3" fill="#C9D6EA"/><g class="pg"><rect x="16" y="10" width="26" height="34" rx="3" fill="#fff" stroke="#B7C6DE" stroke-width="1.2"/><rect x="21" y="16" width="12" height="3" rx="1.5" fill="#2C4A7C"/><rect x="21" y="23" width="16" height="2" rx="1" fill="#C9D6EA"/><rect x="21" y="28" width="14" height="2" rx="1" fill="#C9D6EA"/><rect x="21" y="33" width="16" height="2" rx="1" fill="#C9D6EA"/></g><rect class="beam ph" x="17" y="11" width="24" height="3" rx="1.5" fill="#8FB4E3" opacity=".9"/><rect x="36" y="37" width="18" height="10" rx="5" fill="#2C4A7C"/><text x="45" y="44.3" font-size="6.5" font-weight="800" fill="#fff" text-anchor="middle">A4</text></g>
        @break
@endswitch
</svg>
