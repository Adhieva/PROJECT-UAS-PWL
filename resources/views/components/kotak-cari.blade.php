@props(['q' => '', 'placeholder' => 'Cari...'])

<form method="GET" class="relative w-full max-w-sm">
    <input type="search"
           name="q"
           value="{{ $q }}"
           placeholder="{{ $placeholder }}"
           class="field w-full">
</form>