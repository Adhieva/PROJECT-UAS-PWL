@props(['q' => '', 'placeholder' => 'Cari...', 'hidden' => []])
<form method="GET" class="relative flex min-w-60 flex-1 basis-60">
    @foreach ($hidden as $k => $v)
        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
    @endforeach
    <button type="submit" class="absolute left-1 top-0 grid h-11 w-10 cursor-pointer place-items-center text-muted" aria-label="Cari"><x-icon name="search" /></button>
    <input name="q" value="{{ $q }}" placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}" class="field w-full pl-11">
</form>
