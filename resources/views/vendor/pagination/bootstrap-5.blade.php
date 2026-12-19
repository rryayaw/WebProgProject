{{--
    Site pagination. Overrides Laravel's "pagination::bootstrap-5" view (which
    AppServiceProvider selects), so every ->links() call uses this markup.
--}}
@if ($paginator->hasPages())
    <nav class="gt-pagination" aria-label="Pagination">
        <p class="gt-pagination__summary">
            Showing <span class="gt-num">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span>
            of <span class="gt-num">{{ $paginator->total() }}</span>
        </p>

        <ul class="gt-pagination__list">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="gt-page-btn gt-page-btn--edge is-disabled" aria-disabled="true">
                        <x-icon name="chevron-left" size="18" /><span class="d-none d-sm-inline">Previous</span>
                    </span>
                @else
                    <a class="gt-page-btn gt-page-btn--edge" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Previous page">
                        <x-icon name="chevron-left" size="18" /><span class="d-none d-sm-inline" aria-hidden="true">Previous</span>
                    </a>
                @endif
            </li>

            {{-- Page numbers on wider screens; "2 / 3" on phones. --}}
            <li class="d-sm-none">
                <span class="gt-page-btn gt-num" aria-current="page">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="d-none d-sm-block"><span class="gt-page-btn is-disabled" aria-hidden="true">…</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li class="d-none d-sm-block">
                            @if ($page == $paginator->currentPage())
                                <span class="gt-page-btn is-current" aria-current="page">{{ $page }}</span>
                            @else
                                <a class="gt-page-btn" href="{{ $url }}" aria-label="Page {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a class="gt-page-btn gt-page-btn--edge" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Next page">
                        <span class="d-none d-sm-inline" aria-hidden="true">Next</span><x-icon name="chevron-right" size="18" />
                    </a>
                @else
                    <span class="gt-page-btn gt-page-btn--edge is-disabled" aria-disabled="true">
                        <span class="d-none d-sm-inline">Next</span><x-icon name="chevron-right" size="18" />
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
