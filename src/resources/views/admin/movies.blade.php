{{-- resources/views/admin/movies.blade.php --}}
@extends('admin.layout')
@section('title', 'Фильмы')

@section('content')

<div class="admin-panel">
	<div class="admin-head">
		<h1 class="admin-title">{{ $editing ? 'Редактировать фильм' : 'Новый фильм' }}</h1>

		@if($editing)
		<a href="{{ route('admin.movies.index') }}" class="btn-pill small">Отменить правку</a>
		@endif
	</div>

	<form class="admin-form" method="POST" enctype="multipart/form-data"
		action="{{ $editing ? route('admin.movies.update', $editing) : route('admin.movies.store') }}">
		@csrf
		@if($editing) @method('PUT') @endif

		<div class="field">
			<label for="name">Название</label>
			<input class="input" id="name" name="name" value="{{ old('name', $editing->name ?? '') }}" required>
		</div>

		<div class="field">
			<label for="length">Длительность, мин</label>
			<input class="input" id="length" type="number" name="length" min="1" max="600"
				value="{{ old('length', $editing->length ?? 120) }}" required>
		</div>

		<div class="field full">
			<label>Кэшбэк банков</label>
			<div class="checks">
				@foreach($banks as $code => $label)
				<label class="check-option">
					<input type="checkbox" name="banks[]" value="{{ $code }}"
						{{ in_array($code, old('banks', $editing?->bankCodes() ?? []), true) ? 'checked' : '' }}>
					{{ $label }}
				</label>
				@endforeach
			</div>
		</div>

		<div class="field">
			<label>Пушкинская карта</label>
			<label class="check-option">
				<input type="checkbox" name="pushkin_card" value="1"
					{{ old('pushkin_card', $editing->pushkin_card ?? false) ? 'checked' : '' }}>
				Принимается к оплате
			</label>
		</div>

		<div class="field">
			<label for="poster">Постер (jpg/png, до 4 МБ)</label>
			<input class="input file-input" id="poster" type="file" name="poster" accept="image/*">
		</div>

		<div class="full">
			<button class="btn-pill primary" type="submit">{{ $editing ? 'Сохранить' : 'Добавить фильм' }}</button>
		</div>
	</form>
</div>

<div class="admin-panel">
	<div class="admin-head">
		<h2 class="admin-title">Все фильмы</h2>
	</div>

	<div class="table-wrap">
		<table class="admin-table">
			<thead>
				<tr>
					<th>Постер</th>
					<th>Название</th>
					<th>Мин</th>
					<th>Пушкин</th>
					<th>Банки</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				@forelse($movies as $movie)
				<tr>
					<td>
						@if($movie->posterUrl())
						<img class="thumb" src="{{ $movie->posterUrl() }}" alt="">
						@else
						<div class="thumb"></div>
						@endif
					</td>
					<td>{{ $movie->name }}</td>
					<td class="muted">{{ $movie->length }}</td>
					<td class="muted">{{ $movie->pushkin_card ? 'Да' : 'Нет' }}</td>
					<td>
						@foreach($movie->bankCodes() as $code)
						<span class="bank-badge bank-{{ strtolower($code) }}">{{ $movie->bankLabel($code) }}</span>
						@endforeach
					</td>
					<td>
						<div class="row-actions">
							<a class="btn-pill small" href="{{ route('admin.movies.index', ['edit' => $movie->id]) }}">Изменить</a>

							<form method="POST" action="{{ route('admin.movies.destroy', $movie) }}"
								onsubmit="return confirm('Удалить фильм и все его сеансы?')">
								@csrf @method('DELETE')
								<button class="btn-pill small danger" type="submit">Удалить</button>
							</form>
						</div>
					</td>
				</tr>
				@empty
				<tr>
					<td colspan="6" class="muted">Фильмов нет.</td>
				</tr>
				@endforelse
			</tbody>
		</table>
	</div>
</div>

@endsection