{{-- resources/views/admin/sessions.blade.php --}}
@extends('admin.layout')
@section('title', 'Сеансы')

@section('content')

    <div class="admin-panel">
        <div class="admin-head">
            <h1 class="admin-title">{{ $editing ? 'Редактировать сеанс' : 'Новый сеанс' }}</h1>

            @if($editing)
                <a href="{{ route('admin.sessions.index') }}" class="btn-pill small">Отменить правку</a>
            @endif
        </div>

        <form class="admin-form" method="POST"
              action="{{ $editing ? route('admin.sessions.update', $editing) : route('admin.sessions.store') }}">
            @csrf
            @if($editing) @method('PUT') @endif

            <div class="field">
                <label for="movie_id">Фильм</label>
                <select class="input" id="movie_id" name="movie_id" required>
                    <option value="">— выберите —</option>
                    @foreach($movies as $movie)
                        <option value="{{ $movie->id }}"
                            {{ (int) old('movie_id', $editing->movie_id ?? 0) === $movie->id ? 'selected' : '' }}>
                            {{ $movie->name }} ({{ $movie->length }} мин)
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="hall_id">Кинозал</label>
                <select class="input" id="hall_id" name="hall_id" required>
                    <option value="">— выберите —</option>
                    @foreach($halls as $hall)
                        <option value="{{ $hall->id }}"
                            {{ (int) old('hall_id', $editing->hall_id ?? 0) === $hall->id ? 'selected' : '' }}>
                            {{ $hall->name }} · {{ $hall->rowsCount() }}×{{ $hall->colsCount() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="start">Начало</label>
                <input class="input" id="start" type="datetime-local" name="start"
                       value="{{ old('start', $editing ? $editing->start->format('Y-m-d\TH:i') : now()->addHour()->format('Y-m-d\TH:00')) }}" required>
            </div>

            <div class="field">
                <label for="price">Цена билета, ₽</label>
                <input class="input" id="price" type="number" name="price" min="0"
                       value="{{ old('price', $editing->price ?? 350) }}" required>
            </div>

            <div class="full">
                <button class="btn-pill primary" type="submit">{{ $editing ? 'Сохранить' : 'Добавить сеанс' }}</button>
            </div>
        </form>
    </div>

    <div class="admin-panel">
        <div class="admin-head"><h2 class="admin-title">Расписание</h2></div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>Начало</th><th>Фильм</th><th>Зал</th><th>Конец</th><th>Цена</th><th>Продано</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($sessions as $session)
                        <tr>
                            <td>{{ $session->start->format('d.m.Y H:i') }}</td>
                            <td>{{ $session->movie->name ?? '—' }}</td>
                            <td class="muted">{{ $session->hall->name ?? '—' }}</td>
                            <td class="muted">{{ $session->finish?->format('H:i') }}</td>
                            <td class="muted">{{ $session->price }} ₽</td>
                            <td class="muted">{{ $session->soldCount() }} / {{ $session->hall->capacity() ?? 0 }}</td>
                            <td>
                                <div class="row-actions">
                                    <a class="btn-pill small" href="{{ route('admin.sessions.index', ['edit' => $session->id]) }}">Изменить</a>

                                    <form method="POST" action="{{ route('admin.sessions.destroy', $session) }}"
                                          onsubmit="return confirm('Удалить сеанс вместе с билетами?')">
                                        @csrf @method('DELETE')
                                        <button class="btn-pill small danger" type="submit">Удалить</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="muted">Сеансов нет.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $sessions->links('partails.pagination') }}
    </div>

@endsection