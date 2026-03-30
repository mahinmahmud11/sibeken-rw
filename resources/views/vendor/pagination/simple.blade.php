@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" style="display:flex;gap:8px">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="btn btn--ghost btn--sm disabled" aria-disabled="true">« Prev</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="btn btn--ghost btn--sm" rel="prev">« Prev</a>
        @endif

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn btn--ghost btn--sm" rel="next">Next »</a>
        @else
            <span class="btn btn--ghost btn--sm disabled" aria-disabled="true">Next »</span>
        @endif
    </nav>
@endif
