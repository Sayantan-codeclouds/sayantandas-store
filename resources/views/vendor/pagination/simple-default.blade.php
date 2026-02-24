@if ($paginator->hasPages())
    <nav class="pagination-container" role="navigation" aria-label="Pagination Navigation">
        @if ($paginator->onFirstPage())
            <span class="page-btn disabled" aria-disabled="true">‹</span>
        @else
            <a class="page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev">‹</a>
        @endif

        <span class="page-btn current">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a class="page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next">›</a>
        @else
            <span class="page-btn disabled" aria-disabled="true">›</span>
        @endif
    </nav>
@endif
