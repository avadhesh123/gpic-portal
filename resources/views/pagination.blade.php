@if ($paginator->hasPages())
<nav style="display:flex;gap:.3rem;flex-wrap:wrap">
    @if ($paginator->onFirstPage())
        <span class="btn btn-outline btn-sm" style="opacity:.5">‹ Prev</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-outline btn-sm">‹ Prev</a>
    @endif

    @foreach ($elements as $element)
        @if (is_string($element))
            <span class="btn btn-outline btn-sm" style="opacity:.5">{{ $element }}</span>
        @endif
        @if (is_array($element))
            @foreach ($element as $page => $url)
                @if ($page == $paginator->currentPage())
                    <span class="btn btn-primary btn-sm">{{ $page }}</span>
                @else
                    <a href="{{ $url }}" class="btn btn-outline btn-sm">{{ $page }}</a>
                @endif
            @endforeach
        @endif
    @endforeach

    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-outline btn-sm">Next ›</a>
    @else
        <span class="btn btn-outline btn-sm" style="opacity:.5">Next ›</span>
    @endif
</nav>
@endif
