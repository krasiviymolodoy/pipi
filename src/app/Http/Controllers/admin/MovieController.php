<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\MovieSession;
use Illuminate\Http\Request;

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
            'banks'   => config('cinema.banks') ?? [],
        ]);
    }

    public function store(Request $request)
    {
        Movie::create($this->validated($request));

        return redirect()->route('admin.movies.index')->with('success', 'Фильм добавлен.');
    }

    public function update(Request $request, Movie $movie)
    {
        $movie->update($this->validated($request));

        return redirect()->route('admin.movies.index')->with('success', 'Фильм обновлён.');
    }

    public function destroy(Movie $movie)
    {
        // сначала убираем сеансы, чтобы не осталось висящих записей
        MovieSession::where('movie_id', $movie->id)->delete();

        $movie->delete();

        return redirect()->route('admin.movies.index')->with('success', 'Фильм и его сеансы удалены.');
    }

    private function validated(Request $request): array
    {
        $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'length' => ['required', 'integer', 'min:1', 'max:600'],
            'banks'  => ['nullable', 'array'],
            'poster' => ['nullable', 'image', 'max:4096'],
        ], [
            'name.required'   => 'Укажите название фильма',
            'length.required' => 'Укажите длительность в минутах',
            'poster.image'    => 'Постер должен быть картинкой',
            'poster.max'      => 'Постер больше 4 МБ',
        ]);

        $data = [
            'name'         => $request->input('name'),
            'length'       => (int) $request->input('length'),
            'pushkin_card' => $request->boolean('pushkin_card'),
            'banks'        => $request->input('banks', []),
        ];

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters', 'public');
        }

        return $data;
    }
}