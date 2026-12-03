@if ($paginator->total() > 0)
    <nav class="pg" role="navigation" aria-label="Постраничная навигация">
        <span class="pg__count">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} из {{ $paginator->total() }}
        </span>

        @if ($paginator->hasPages())
            <div class="pg__list">
                @if ($paginator->onFirstPage())
                    <span class="pg__item is-disabled" aria-disabled="true">‹</span>
                @else
                    <a class="pg__item" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Предыдущая страница">‹</a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="pg__gap">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span class="pg__item is-active" aria-current="page">{{ $page }}</span>
                            @else
                                <a class="pg__item" href="{{ $url }}" aria-label="Страница {{ $page }}">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a class="pg__item" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Следующая страница">›</a>
                @else
                    <span class="pg__item is-disabled" aria-disabled="true">›</span>
                @endif
            </div>
        @endif
    </nav>
@endif