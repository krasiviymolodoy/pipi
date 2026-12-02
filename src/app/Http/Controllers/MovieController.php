<?php
// app/Http/Controllers/MovieController.php
// Афиша и страница фильма.

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\MovieSession;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MovieController extends Controller
{
    /**
     * Афиша.
     * Показываем все фильмы, а под каждым — сеансы на выбранный день.
     * Так афиша не пустеет, если на конкретную дату сеансов ещё нет.
     */
    public function index(Request $request)
    {
        $selectedDate = $this->resolveDate($request);
        $dates = $this->buildDates();

        $dayStart = $selectedDate->copy()->startOfDay();
        $dayEnd   = $selectedDate->copy()->endOfDay();

        $movies = Movie::query()
            ->with(['sessions' => function ($query) use ($dayStart, $dayEnd) {
                $query->whereBetween('start', [$dayStart, $dayEnd])
                      ->orderBy('start');
            }])
            ->orderBy('name')
            ->get();

        Log::debug('Афиша открыта', [
            'date'   => $selectedDate->toDateString(),
            'movies' => $movies->count(),
        ]);

        return view('movies.index', [
            'movies'       => $movies,
            'dates'        => $dates,
            'selectedDate' => $selectedDate,
        ]);
    }

    /**
     * Страница фильма: все ближайшие сеансы, сгруппированные по залам.
     */
    public function show(Movie $movie)
    {
        $sessions = MovieSession::query()
            ->with('hall')
            ->where('movie_id', $movie->id)
            ->where('start', '>=', now()->subMinutes(30))
            ->orderBy('start')
            ->get();

        // Группируем по названию зала, чтобы на странице были блоки «Зал 1», «Зал 2»...
        $byHall = $sessions->groupBy(function ($session) {
            return $session->hall->name ?? 'Зал';
        });

        return view('movies.show', [
            'movie'  => $movie,
            'byHall' => $byHall,
        ]);
    }

    /**
     * Дата из ?date=YYYY-MM-DD. Если мусор или дата из прошлого — берём сегодня.
     */
    private function resolveDate(Request $request): Carbon
    {
        $raw = $request->query('date');

        if (! $raw) {
            return Carbon::today();
        }

        try {
            $date = Carbon::createFromFormat('Y-m-d', $raw)->startOfDay();
        } catch (\Throwable $e) {
            Log::warning('Кривая дата в запросе', ['date' => $raw]);
            return Carbon::today();
        }

        if ($date->lt(Carbon::today())) {
            return Carbon::today();
        }

        return $date;
    }

    /**
     * Полоса дат: сегодня + N дней из конфига.
     */
    private function buildDates(): array
    {
        $days = config('cinema.days_in_strip');
        $dates = [];

        for ($i = 0; $i < $days; $i++) {
            $dates[] = Carbon::today()->addDays($i);
        }

        return $dates;
    }
}