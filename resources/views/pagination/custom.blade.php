@if ($paginator->hasPages())
    <div class="flex items-center justify-between gap-3 px-[18px] py-3">
        @if ($paginator->onFirstPage())
            <span class="btn-outline pointer-events-none opacity-40">&larr; Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn-outline">&larr; Sebelumnya</a>
        @endif
        <span class="text-muted">Halaman {{ $paginator->currentPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn-outline">Berikutnya &rarr;</a>
        @else
            <span class="btn-outline pointer-events-none opacity-40">Berikutnya &rarr;</span>
        @endif
    </div>
@endif
