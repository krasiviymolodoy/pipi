{{-- resources/views/movies/show.blade.php --}}
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $movie->name }} — КАДР</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
</head>
<body>

    @include('partails.header')

    <div class="booking-page">

        <div class="movie-hero">
            @if($movie->posterUrl())
                <img src="{{ $movie->posterUrl() }}" alt="{{ $movie->name }}">
            @else
                <div class="poster-placeholder">Нет постера</div>
            @endif

            <div>
                <h1>{{ $movie->name }}</h1>
                <div class="movie-facts">
                    <span>{{ $movie->length }} мин</span>
                    @if($movie->pushkin_card)
                        <span class="badge-pushkin">Пушкинская карта</span>
                    @endif
                </div>
            </div>
        </div>

        @forelse($byHall as $hallName => $sessions)
            <section class="hall-block">
                <h2 class="hall-name">{{ $hallName }}</h2>

                <div class="session-grid">
                    @foreach($sessions as $session)
                        <a class="session-card" href="{{ route('booking.seats', $session) }}">
                            <b>{{ $session->timeLabel() }}</b>
                            <span>{{ $session->start->format('d.m') }} · {{ $session->price }} ₽ · свободно {{ $session->freeCount() }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @empty
            <section class="hall-block">
                <h2 class="hall-name">Сеансов пока нет</h2>
                <p class="muted-text">Загляните позже или выберите другой фильм.</p>
            </section>
        @endforelse

    </div>

</body>
</html>