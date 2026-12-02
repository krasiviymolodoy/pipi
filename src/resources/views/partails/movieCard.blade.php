{{-- resources/views/partails/movieCard.blade.php --}}
@props(['movie'])

<a href="{{ route('movies.show', $movie) }}"
   class="movie-card"
   data-title="{{ mb_strtolower($movie->name) }}"
   data-pushkin="{{ $movie->pushkin_card ? '1' : '0' }}">

    <div class="poster-box">

        @if($movie->pushkin_card || count($movie->bankCodes()) > 0)
            <div class="badges-row">
                @if($movie->pushkin_card)
                    <span class="badge-pushkin">Пушкинская карта</span>
                @endif

                @foreach($movie->bankCodes() as $bank)
                    <span class="bank-badge bank-{{ strtolower($bank) }}">
                        {{ $movie->bankLabel($bank) }}
                    </span>
                @endforeach
            </div>
        @endif

        @if($movie->posterUrl())
            <img src="{{ $movie->posterUrl() }}" alt="{{ $movie->name }}" loading="lazy">
        @else
            <div class="poster-placeholder">Нет постера</div>
        @endif

        <div class="poster-overlay">
            <span class="buy-tag">Расписание и билеты →</span>
        </div>
    </div>

    <div class="movie-meta">
        <h3 class="movie-title">{{ $movie->name }}</h3>
        <span class="movie-sub">{{ $movie->length }} мин</span>

        @if($movie->sessions->isNotEmpty())
            <div class="sessions-row">
                @foreach($movie->sessions->take(4) as $session)
                    <span class="session-time">{{ $session->timeLabel() }}</span>
                @endforeach

                @if($movie->sessions->count() > 4)
                    <span class="sessions-more">+{{ $movie->sessions->count() - 4 }}</span>
                @endif
            </div>
        @else
            <span class="movie-sub">На этот день сеансов нет</span>
        @endif
    </div>
</a>