@props(['jenis' => 'search', 'judul', 'teks' => ''])
<div {{ $attributes->merge(['class' => 'empty']) }} style="grid-column:1/-1">
@switch($jenis)
    @case('cart')
        <svg viewBox="0 0 132 112" aria-hidden="true"><ellipse class="esh ph" cx="66" cy="102" rx="40" ry="5" fill="currentColor" opacity=".14"/><g class="ecart ph"><path d="M14 22h13l7 14" stroke="var(--btn)" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/><path d="M34 36h66l-9 32H41z" fill="var(--soft)" stroke="var(--btn)" stroke-width="4" stroke-linejoin="round"/><path d="M52 38l3 28M68 38v28M84 38l-3 28M38 52h58" stroke="var(--accent)" stroke-width="2" opacity=".8"/><g class="wh ph"><circle cx="50" cy="84" r="7" fill="var(--solid)" stroke="var(--btn)" stroke-width="3.5"/><path d="M50 79v10M45 84h10" stroke="var(--btn)" stroke-width="1.8"/></g><g class="wh ph"><circle cx="86" cy="84" r="7" fill="var(--solid)" stroke="var(--btn)" stroke-width="3.5"/><path d="M86 79v10M81 84h10" stroke="var(--btn)" stroke-width="1.8"/></g><circle class="ed ph" cx="56" cy="22" r="3.4" fill="var(--accent)"/><circle class="ed ph" style="--od:-.25s" cx="68" cy="18" r="3.4" fill="var(--accent)"/><circle class="ed ph" style="--od:-.5s" cx="80" cy="22" r="3.4" fill="var(--accent)"/></g></svg>
        @break
    @case('receipt')
        <svg viewBox="0 0 132 112" aria-hidden="true"><ellipse class="esh ph" cx="66" cy="104" rx="34" ry="5" fill="currentColor" opacity=".14"/><g class="erc ph"><path d="M36 12H96V90L90 84 84 90 78 84 72 90 66 84 60 90 54 84 48 90 42 84 36 90Z" fill="var(--solid)" stroke="var(--field)" stroke-width="2.5" stroke-linejoin="round"/><rect x="46" y="24" width="30" height="6" rx="3" fill="var(--accent)"/><rect x="46" y="38" width="40" height="4" rx="2" fill="var(--field)" opacity=".4"/><rect x="46" y="48" width="34" height="4" rx="2" fill="var(--field)" opacity=".4"/><rect x="46" y="58" width="40" height="4" rx="2" fill="var(--field)" opacity=".4"/><rect x="62" y="68" width="24" height="6" rx="3" fill="var(--btn)" opacity=".75"/></g></svg>
        @break
    @default
        <svg viewBox="0 0 132 112" aria-hidden="true"><ellipse class="esh ph" cx="62" cy="102" rx="36" ry="5" fill="currentColor" opacity=".14"/><g class="erc ph"><rect x="34" y="10" width="58" height="76" rx="8" fill="var(--solid)" stroke="var(--field)" stroke-width="2.5"/><rect x="44" y="22" width="26" height="6" rx="3" fill="var(--accent)"/><rect x="44" y="36" width="38" height="4" rx="2" fill="var(--field)" opacity=".4"/><rect x="44" y="46" width="30" height="4" rx="2" fill="var(--field)" opacity=".4"/><rect x="44" y="56" width="34" height="4" rx="2" fill="var(--field)" opacity=".4"/></g><g class="emg ph"><circle cx="84" cy="66" r="15" fill="var(--solid)" fill-opacity=".55" stroke="var(--btn)" stroke-width="4.5"/><path d="M95 77l14 14" stroke="var(--btn)" stroke-width="6" stroke-linecap="round"/><path d="M78 62a6 6 0 0112 0" stroke="var(--accent)" stroke-width="2.5" stroke-linecap="round" fill="none"/></g></svg>
        @break
@endswitch
    <b>{{ $judul }}</b>
    <span>{{ $teks }}</span>
</div>
