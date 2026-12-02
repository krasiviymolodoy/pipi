<?php
// app/Http/Controllers/Admin/SessionController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hall;
use App\Models\Movie;
use App\Models\MovieSession;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SessionController extends Controller
{
    public function index(Request $request)
    {
        $sessions = MovieSession::query()
            ->with(['movie', 'hall'])
            ->orderByDesc('start')
            ->paginate(25);

        $editing = null;
        if ($request->query('edit')) {
            $editing = MovieSession::find($request->query('edit'));
        }

        return view('admin.sessions', [
            'sessions' => $sessions,
            'movies'   => Movie::orderBy('name')->get(),
            'halls'    => Hall::orderBy('name')->get(),
            'editing'  => $editing,
        ]);
    }

    public function store(Request $request)
    {
        MovieSession::create($this->buildData($request));

        return redirect()->route('admin.sessions.index')->with('success', 'Сеанс добавлен.');
    }

    public function update(Request $request, MovieSession $session)
    {
        $session->update($this->buildData($request));

        return redirect()->route('admin.sessions.index')->with('success', 'Сеанс обновлён.');
    }

    public function destroy(MovieSession $session)
    {
        $session->delete();

        return redirect()->route('admin.sessions.index')->with('success', 'Сеанс удалён.');
    }

    /**
     * Конец сеанса считаем сами: длительность фильма + реклама из конфига.
     */
    private function buildData(Request $request): array
    {
        $request->validate([
            'movie_id' => ['required', 'exists:movies,id'],
            'hall_id'  => ['required', 'exists:halls,id'],
            'start'    => ['required', 'date'],
            'price'    => ['required', 'integer', 'min:0', 'max:100000'],
        ], [
            'movie_id.required' => 'Выберите фильм.',
            'hall_id.required'  => 'Выберите зал.',
            'start.required'    => 'Укажите дату и время.',
            'price.required'    => 'Укажите цену.',
        ]);

        $movie = Movie::findOrFail($request->input('movie_id'));
        $start = Carbon::parse($request->input('start'));

        $minutes = (int) $movie->length + (int) config('cinema.trailer_minutes');

        return [
            'movie_id' => $movie->id,
            'hall_id'  => (int) $request->input('hall_id'),
            'start'    => $start,
            'finish'   => $start->copy()->addMinutes($minutes),
            'price'    => (int) $request->input('price'),
        ];
    }
}