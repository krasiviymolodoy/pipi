@props(['movie'])

<a href="{{ url('/movies/' . $movie->id) }}"
   class="movie-card"
   data-title="{{ mb_strtolower($movie->name) }}"
   data-pushkin="{{ $movie->pushkin_card ? '1' : '0' }}">

    <div class="poster-box">
        @if($movie->pushkin_card || !empty($movie->banks))
            <div class="badges-row">
                @if($movie->pushkin_card)
                    <span class="badge-pushkin">Пушкинская карта</span>
                @endif

                @foreach($movie->banks ?? [] as $bank)
                    <span class="bank-badge bank-{{ strtolower($bank) }}">
                        {{ $movie->bankLabel($bank) }}
                    </span>
                @endforeach
            </div>
        @endif

        @if(!empty($movie->poster))
            <img src="{{ str_starts_with($movie->poster, 'http') ? $movie->poster : asset('storage/' . $movie->poster) }}"
                 alt="{{ $movie->name }}"
                 loading="lazy"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
            <div class="poster-placeholder" style="display:none">Нет постера</div>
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
                    <span class="session-time">{{ $session->start->format('H:i') }}</span>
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