@if ($paginator->hasPages())
    @if ($paginator->onFirstPage())
        <span class="page-link is-disabled" aria-disabled="true">{{ __('app.pagination.previous') }}</span>
    @else
        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev">{{ __('app.pagination.previous') }}</a>
    @endif

    <span class="page-status">{{ __('app.pagination.status', ['current' => $paginator->currentPage(), 'last' => $paginator->lastPage()]) }}</span>

    @if ($paginator->hasMorePages())
        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('app.pagination.next') }}</a>
    @else
        <span class="page-link is-disabled" aria-disabled="true">{{ __('app.pagination.next') }}</span>
    @endif
@endif
