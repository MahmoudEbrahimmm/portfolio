@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="custom-dark-pagination d-flex flex-column align-items-center my-4">
        <ul class="pagination-list d-flex align-items-center gap-2 list-unstyled m-0 p-0">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                    <span class="page-link-pill disabled">
                        <i class="fas fa-chevron-left me-1"></i> Prev
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link-pill" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')">
                        <i class="fas fa-chevron-left me-1"></i> Prev
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link-pill dots">{{ $element }}</span>
                    </li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link-pill active">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link-pill" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link-pill" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')">
                        Next <i class="fas fa-chevron-right ms-1"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                    <span class="page-link-pill disabled">
                        Next <i class="fas fa-chevron-right ms-1"></i>
                    </span>
                </li>
            @endif
        </ul>

        <div class="pagination-info text-muted small mt-3">
            Showing <span class="text-white fw-bold">{{ $paginator->firstItem() ?? 0 }}</span> to <span class="text-white fw-bold">{{ $paginator->lastItem() ?? 0 }}</span> of <span class="text-white fw-bold">{{ $paginator->total() }}</span> projects
        </div>
    </nav>
@endif
