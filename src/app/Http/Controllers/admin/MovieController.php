<?php
// app/Http/Controllers/Admin/MovieController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\MovieSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        $movies = Movie::orderBy('name')->get();

        $editing = null;
        if ($request->query('edit')) {
            $editing = Movie::find($request->query('edit'));
        }

        return view('admin.movies', [
            'movies'  => $movies,
            'editing' => $editing,
            'banks'   => config('cinema.banks'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateMovie($request);

        $movie = Movie::create($data);

        Log::info('Фильм добавлен', ['movie_id' => $movie->id]);

        return redirect()->route('admin.movies.index')->with('success', 'Фильм добавлен.');
    }

    public function update(Request $request, Movie $movie)
    {
        $data = $this->validateMovie($request);

        $movie->update($data);

        return redirect()->route('admin.movies.index')->with('success', 'Фильм обновлён.');
    }

    public function destroy(Movie $movie)
    {
        // Сеансы удаляем явно, чтобы не осталось висящих записей
        MovieSession::where('movie_id', $movie->id)->delete();

        $movie->delete();

        Log::info('Фильм удалён', ['movie_id' => $movie->id]);

        return redirect()->route('admin.movies.index')->with('success', 'Фильм и его сеансы удалены.');
    }

    /**
     * Одна валидация на создание и редактирование.
     */
    private function validateMovie(Request $request): array
    {
        $bankKeys = implode(',', array_keys(config('cinema.banks')));

        $request->validate([
            'name'    => ['required', 'string', 'max:255'],
            'length'  => ['required', 'integer', 'min:1', 'max:600'],
            'banks'   => ['nullable', 'array'],
            'banks.*' => ['in:' . $bankKeys],
            'poster'  => ['nullable', 'image', 'max:4096'],
        ], [
            'name.required'   => 'Укажите название фильма.',
            'length.required' => 'Укажите длительность.',
            'poster.image'    => 'Постер должен быть картинкой.',
            'poster.max'      => 'Постер больше 4 МБ.',
        ]);

        $data = [
            'name'         => $request->input('name'),
            'length'       => (int) $request->input('length'),
            'pushkin_card' => $request->boolean('pushkin_card'),
            'banks'        => array_values($request->input('banks', [])),
        ];

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        return $data;
    }
}