@props(['items'])
@if ($items->hasPages())
    <nav class="mt-4 flex items-center justify-between gap-3" aria-label="Halaman">
        @if ($items->onFirstPage())<span class="w-28"></span>@else<a class="btn btn-line w-28" href="{{ $items->previousPageUrl() }}" rel="prev">Sebelumnya</a>@endif
        <span class="text-sm text-muted">{{ $items->currentPage() }} dari {{ $items->lastPage() }}</span>
        @if ($items->hasMorePages())<a class="btn btn-line w-28" href="{{ $items->nextPageUrl() }}" rel="next">Berikutnya</a>@else<span class="w-28"></span>@endif
    </nav>
@endif
