
@php
    $playing = collect($movies)->filter(fn ($movie) => $movie->sessions->isNotEmpty());
@endphp
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>КАДР — Афиша</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    @include('partails.header')
    @include('partails.tools', ['dates' => $dates, 'selectedDate' => $selectedDate])

    <main class="main-content">
        <div class="container">
            <div class="movies-grid" id="moviesGrid">
                @forelse ($playing as $movie)
                    @include('partails.movieCard', ['movie' => $movie])
                @empty
                    <div class="empty-state">
                        <h3>На этот день сеансов нет</h3>
                        <p>Выберите другую дату — расписание составлено на неделю вперёд.</p>
                    </div>
                @endforelse
            </div>

            <div class="empty-state" id="filterEmpty" hidden>
                <h3>Ничего не найдено</h3>
                <p>Измените запрос или отключите фильтр</p>
            </div>
        </div>
    </main>

    <script src="{{ asset('js/movies.js') }}" defer></script>
</body>
</html>