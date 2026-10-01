@if ($paginator->total() > 0)
    <div class="doxa-pagination-wrapper" style="display: flex; justify-content: flex-start; align-items: center; width: 100%; margin-top: 18px;">
        <!-- Pagination Navigation Buttons (Left-Aligned) -->
        <nav role="navigation" aria-label="Pagination Navigation" class="doxa-pagination-nav" style="display: inline-flex; align-items: center; gap: 6px;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <span class="doxa-page-btn disabled" aria-disabled="true" style="opacity: 0.5; cursor: not-allowed;">
                    <i class="fa-solid fa-chevron-left" style="font-size: 11px;"></i>
                    <span>Prev</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="doxa-page-btn" aria-label="Previous Page">
                    <i class="fa-solid fa-chevron-left" style="font-size: 11px;"></i>
                    <span>Prev</span>
                </a>
            @endif

            {{-- Page Numbers --}}
            @if (!$paginator->hasPages())
                <span class="doxa-page-btn active" aria-current="page">1</span>
            @else
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span class="doxa-page-dots" aria-disabled="true">{{ $element }}</span>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="doxa-page-btn active" aria-current="page">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="doxa-page-btn" aria-label="Page {{ $page }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="doxa-page-btn" aria-label="Next Page">
                    <span>Next</span>
                    <i class="fa-solid fa-chevron-right" style="font-size: 11px;"></i>
                </a>
            @else
                <span class="doxa-page-btn disabled" aria-disabled="true" style="opacity: 0.5; cursor: not-allowed;">
                    <span>Next</span>
                    <i class="fa-solid fa-chevron-right" style="font-size: 11px;"></i>
                </span>
            @endif
        </nav>
    </div>
@endif
