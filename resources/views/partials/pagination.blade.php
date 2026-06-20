@if ($paginator->hasPages())
    <ul class="pagination" role="navigation">
        @if ($paginator->onFirstPage())
            <li aria-disabled="true"><span>‹</span></li>
        @else
            <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev">‹</a></li>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <li aria-disabled="true"><span>{{ $element }}</span></li>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <li class="active" aria-current="page"><span>{{ $page }}</span></li>
                    @else
                        <li><a href="{{ $url }}">{{ $page }}</a></li>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <li><a href="{{ $paginator->nextPageUrl() }}" rel="next">›</a></li>
        @else
            <li aria-disabled="true"><span>›</span></li>
        @endif
    </ul>
@endif
