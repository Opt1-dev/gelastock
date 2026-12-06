@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Paginación">
        @if ($paginator->onFirstPage())
            <span class="btn btn--ghost btn--sm is-disabled"><i class="ti ti-chevron-left" aria-hidden="true"></i> Anterior</span>
        @else
            <a class="btn btn--ghost btn--sm" href="{{ $paginator->previousPageUrl() }}" rel="prev"><i class="ti ti-chevron-left" aria-hidden="true"></i> Anterior</a>
        @endif

        <span class="pagination__info">Página {{ $paginator->currentPage() }} de {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a class="btn btn--ghost btn--sm" href="{{ $paginator->nextPageUrl() }}" rel="next">Siguiente <i class="ti ti-chevron-right" aria-hidden="true"></i></a>
        @else
            <span class="btn btn--ghost btn--sm is-disabled">Siguiente <i class="ti ti-chevron-right" aria-hidden="true"></i></span>
        @endif
    </nav>
@endif
