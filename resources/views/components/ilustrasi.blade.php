@props(['nama' => '', 'kategori' => ''])
@php
    $n = strtolower($nama);
    $c = strtolower($kategori);
    $jenis = match (true) {
        (bool) preg_match('/pulpen|bolpen|\bpen\b|ballpoint/', $n) => 'pen',
        (bool) preg_match('/pensil|pencil/', $n) => 'pencil',
        (bool) preg_match('/hapus|eraser/', $n) => 'eraser',
        (bool) preg_match('/\bmap\b|folder/', $n) => 'folder',
        (bool) preg_match('/hvs|kertas|\bf4\b|\ba4\b|\brim\b/', $n) => 'paper',
        (bool) preg_match('/buku|notes|catatan/', $n), str_contains($c, 'buku') => 'book',
        str_contains($c, 'alat tulis') => 'cup',
        str_contains($c, 'kertas') => 'paper',
        default => 'box',
    };
@endphp
<svg class="il" viewBox="0 0 64 64" role="img" aria-label="{{ $nama }}">
@switch($jenis)
    @case('pen')
        <circle cx="32" cy="33" r="27" fill="#DCE7F7"/><g class="ob"><g transform="rotate(-38 32 32)"><rect x="27" y="6" width="10" height="38" rx="5" fill="#16294A"/><rect x="27" y="15" width="10" height="4" fill="#8FB4E3"/><rect x="36" y="8" width="2.8" height="16" rx="1.4" fill="#C9D6EA"/><path d="M27 44h10l-5 11z" fill="#E4ECF8"/><path d="M30.2 50.5h3.6L32 55z" fill="#16294A"/></g></g>
        @break
    @case('pencil')
        <circle cx="32" cy="33" r="27" fill="#FFF1CF"/><g class="ob"><g transform="rotate(38 32 32)"><rect x="27" y="6" width="10" height="7" rx="3" fill="#F28B9C"/><rect x="27" y="12" width="10" height="4" fill="#B8C4D8"/><rect x="27" y="16" width="10" height="28" fill="#F5C242"/><rect x="27" y="16" width="3" height="28" fill="#E5A92A"/><path d="M27 44h10l-5 11z" fill="#F2D3A0"/><path d="M30 50.5h4L32 55.5z" fill="#3A3F4D"/><text x="33" y="35" font-size="6.5" font-weight="800" fill="#7A5300" text-anchor="middle" transform="rotate(90 33 33)">2B</text></g></g>
        @break
    @case('eraser')
        <circle cx="32" cy="33" r="27" fill="#FFE3E8"/><g class="ob"><g transform="rotate(-18 32 32)"><rect x="9" y="22" width="46" height="21" rx="6" fill="#F7A6B5"/><path d="M9 28a6 6 0 016-6h17v21H15a6 6 0 01-6-6z" fill="#3B6FC4"/><rect x="12" y="25" width="16" height="3" rx="1.5" fill="#fff" opacity=".35"/></g><circle cx="50" cy="51" r="1.8" fill="#F7A6B5"/><circle cx="44" cy="54" r="1.2" fill="#F7A6B5"/><circle cx="55" cy="46" r="1.2" fill="#F7A6B5"/></g>
        @break
    @case('folder')
        <circle cx="32" cy="33" r="27" fill="#D9F3EE"/><g class="ob"><path d="M10 20a4 4 0 014-4h14l5 5h17a4 4 0 014 4v24a4 4 0 01-4 4H14a4 4 0 01-4-4z" fill="#2FA391"/><rect x="17" y="19" width="28" height="15" rx="2" fill="#fff"/><rect x="21" y="23" width="14" height="2.5" rx="1.2" fill="#8FB4E3"/><rect x="21" y="28" width="20" height="2" rx="1" fill="#C9D6EA"/><rect x="10" y="27" width="44" height="25" rx="4" fill="#5FD0BE"/><circle cx="32" cy="42" r="3.2" fill="#1E8E7F"/></g>
        @break
    @case('paper')
        <circle cx="32" cy="33" r="27" fill="#E6EEF9"/><g class="ob"><rect x="18" y="12" width="28" height="4" rx="1.5" fill="#fff" stroke="#B7C6DE" stroke-width="1"/><rect x="15" y="16" width="34" height="4" rx="1.5" fill="#fff" stroke="#B7C6DE" stroke-width="1"/><rect x="12" y="20" width="40" height="32" rx="3" fill="#fff" stroke="#B7C6DE" stroke-width="1.2"/><rect x="12" y="20" width="40" height="7" rx="3" fill="#8FB4E3"/><rect x="20" y="31" width="24" height="15" rx="2.5" fill="#2C4A7C"/><text x="32" y="42.5" font-size="9" font-weight="800" fill="#fff" text-anchor="middle">A4</text></g>
        @break
    @case('book')
        <circle cx="32" cy="33" r="27" fill="#DCE7F7"/><g class="ob"><rect x="19" y="11" width="30" height="42" rx="3" fill="#fff" stroke="#B7C6DE" stroke-width="1.5"/><rect x="15" y="9" width="30" height="42" rx="3.5" fill="#2C4A7C"/><rect x="15" y="9" width="6" height="42" rx="3" fill="#16294A"/><rect x="26" y="17" width="14" height="13" rx="2" fill="#fff"/><rect x="28" y="20" width="10" height="2" rx="1" fill="#8FB4E3"/><rect x="28" y="24" width="7" height="2" rx="1" fill="#C9D6EA"/><g fill="#8FB4E3"><circle cx="18" cy="16" r="1.1"/><circle cx="18" cy="24" r="1.1"/><circle cx="18" cy="32" r="1.1"/><circle cx="18" cy="40" r="1.1"/></g></g>
        @break
    @case('cup')
        <circle cx="32" cy="33" r="27" fill="#DCE7F7"/><g class="ob"><rect x="23" y="8" width="5" height="28" rx="2.5" fill="#F5C242" transform="rotate(-12 25 34)"/><rect x="30" y="6" width="5" height="30" rx="2.5" fill="#E8576B" transform="rotate(3 32 34)"/><rect x="37" y="10" width="5" height="26" rx="2.5" fill="#3FB7A6" transform="rotate(16 39 34)"/><path d="M17 31h30l-3 23a3 3 0 01-3 2.5H23a3 3 0 01-3-2.5z" fill="#2C4A7C"/><path d="M19 39h26" stroke="#8FB4E3" stroke-width="2"/></g>
        @break
    @default
        <circle cx="32" cy="33" r="27" fill="hsl(215 70% 92%)"/><g class="ob"><path d="M32 13L52 23 32 33 12 23z" fill="hsl(215 62% 72%)"/><path d="M12 23l20 10v21L12 44z" fill="hsl(215 58% 52%)"/><path d="M52 23L32 33v21l20-10z" fill="hsl(215 56% 40%)"/><path d="M22 18l20 10" stroke="#fff" stroke-width="2" stroke-linecap="round" opacity=".7"/></g>
        @break
@endswitch
</svg>
