<style>
    .pagination {
        display: flex;
        justify-content: center;
    }

    .pagination .page-item.disabled .page-link {
        cursor: not-allowed;
    }

    .pagination .page-link {
        padding: 6px 12px;
        line-height: 1.5;
    }
</style>
<div class="pagination justify-content-center">
    <ul class="pagination">
        {{-- First Page Link --}}
        @if ($paginator->onFirstPage())
            <li class="page-item disabled">
                <span class="page-link">FIRST</span>
            </li>
        @else
            <li class="page-item">
                <a href="{{ $paginator->url(1) }}" class="page-link" rel="prev">FIRST</a>
            </li>
        @endif

        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <li class="page-item disabled">
                <span class="page-link">PREVIOUS</span>
            </li>
        @else
            <li class="page-item">
                <a href="{{ $paginator->previousPageUrl() }}" class="page-link" rel="prev">PREVIOUS</a>
            </li>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <li class="page-item disabled">
                    <span class="page-link">{{ $element }}</span>
                </li>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @php
                    $currentPage = $paginator->currentPage();
                    $lastPage = $paginator->lastPage();
                    $linksToShow = 5; // Number of links to show before and after ellipsis
                @endphp

                {{-- First page links --}}
                @foreach ($element as $page => $url)
                    @if ($page <= $linksToShow || $page >= $lastPage - $linksToShow || abs($page - $currentPage) < $linksToShow)
                        {{-- Display page links if it's one of the first five pages or last two pages --}}
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                            </li>
                        @endif
                    @elseif ($page == $linksToShow + 1 || $page == $lastPage - $linksToShow - 1)
                        {{-- Display ellipsis --}}
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <li class="page-item">
                <a href="{{ $paginator->nextPageUrl() }}" class="page-link" rel="next">NEXT</a>
            </li>
        @else
            <li class="page-item disabled">
                <span class="page-link">NEXT</span>
            </li>
        @endif

        {{-- Last Page Link --}}
        @if ($paginator->hasMorePages())
            <li class="page-item">
                <a href="{{ $paginator->url($paginator->lastPage()) }}" class="page-link" rel="next">LAST</a>
            </li>
        @else
            <li class="page-item disabled">
                <span class="page-link">LAST</span>
            </li>
        @endif
    </ul>
</div>

