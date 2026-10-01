<!-- DoxaOS Custom Styled Pagination Blade Partial -->
@if ($paginator->total() > 0)
    <div class="pagination-wrapper" style="display: flex; align-items: center; justify-content: flex-start; padding: 16px 20px; border-top: 1px solid var(--border, #E8EEF5); background: var(--surface, #FFFFFF); font-size: 13px; color: var(--text-muted, #64748B);">
        <ul class="pagination-links" style="display: flex; gap: 6px; list-style: none; margin: 0; padding: 0; align-items: center;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" style="opacity: 0.5; pointer-events: none;">
                    <span class="btn btn-outline-white btn-sm" style="padding: 4px 10px; font-size: 12px;">
                        <i class="fa-solid fa-chevron-left"></i> Prev
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-outline-white btn-sm" style="padding: 4px 10px; font-size: 12px;">
                        <i class="fa-solid fa-chevron-left"></i> Prev
                    </a>
                </li>
            @endif

            {{-- Page Numbers --}}
            @if (!$paginator->hasPages())
                <li class="page-item active">
                    <span class="btn btn-primary-gradient btn-sm" style="padding: 4px 10px; font-size: 12px; font-weight: 700; min-width: 32px; text-align: center;">1</span>
                </li>
            @else
                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <li class="page-item disabled"><span style="padding: 4px 8px;">{{ $element }}</span></li>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active">
                                    <span class="btn btn-primary-gradient btn-sm" style="padding: 4px 10px; font-size: 12px; font-weight: 700; min-width: 32px; text-align: center;">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a href="{{ $url }}" class="btn btn-outline-white btn-sm" style="padding: 4px 10px; font-size: 12px; min-width: 32px; text-align: center;">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-outline-white btn-sm" style="padding: 4px 10px; font-size: 12px;">
                        Next <i class="fa-solid fa-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled" style="opacity: 0.5; pointer-events: none;">
                    <span class="btn btn-outline-white btn-sm" style="padding: 4px 10px; font-size: 12px;">
                        Next <i class="fa-solid fa-chevron-right"></i>
                    </span>
                </li>
            @endif
        </ul>
    </div>
@endif
