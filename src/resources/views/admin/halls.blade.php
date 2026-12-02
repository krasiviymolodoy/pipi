{{-- resources/views/admin/halls.blade.php --}}
@extends('admin.layout')
@section('title', 'Кинозалы')

@section('content')

<div class="admin-panel">
	<div class="admin-head">
		<h1 class="admin-title">{{ $editing ? 'Редактировать зал' : 'Новый кинозал' }}</h1>

		@if($editing)
		<a href="{{ route('admin.halls.index') }}" class="btn-pill small">Отменить правку</a>
		@endif
	</div>

	<form class="admin-form" method="POST"
		action="{{ $editing ? route('admin.halls.update', $editing) : route('admin.halls.store') }}">
		@csrf
		@if($editing) @method('PUT') @endif

		<div class="field">
			<label for="name">Название зала</label>
			<input class="input" id="name" name="name" value="{{ old('name', $editing->name ?? '') }}" required>
		</div>

		<div class="field">
			<label for="rows">Рядов</label>
			<input class="input" id="rows" type="number" name="rows" min="1" max="30"
				value="{{ old('rows', $editing?->rowsCount() ?? config('cinema.default_rows')) }}" required>
		</div>

		<div class="field">
			<label for="cols">Мест в ряду</label>
			<input class="input" id="cols" type="number" name="cols" min="1" max="40"
				value="{{ old('cols', $editing?->colsCount() ?? config('cinema.default_cols')) }}" required>
		</div>

		<div class="field field-bottom">
			<button class="btn-pill primary" type="submit">{{ $editing ? 'Сохранить' : 'Создать зал' }}</button>
		</div>
	</form>
</div>

<div class="admin-panel">
	<div class="admin-head">
		<h2 class="admin-title">Залы</h2>
	</div>

	<div class="table-wrap">
		<table class="admin-table">
			<thead>
				<tr>
					<th>Зал</th>
					<th>Схема</th>
					<th>Мест</th>
					<th>Сеансов</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
				@forelse($halls as $hall)
				<tr>
					<td>{{ $hall->name }}</td>
					<td class="muted">{{ $hall->rowsCount() }} × {{ $hall->colsCount() }}</td>
					<td class="muted">{{ $hall->capacity() }}</td>
					<td class="muted">{{ $hall->sessions_count }}</td>
					<td>
						<div class="row-actions">
							<a class="btn-pill small" href="{{ route('admin.halls.index', ['edit' => $hall->id]) }}">Изменить</a>

							<form method="POST" action="{{ route('admin.halls.destroy', $hall) }}"
								onsubmit="return confirm('Удалить зал?')">
								@csrf @method('DELETE')
								<button class="btn-pill small danger" type="submit">Удалить</button>
							</form>
						</div>
					</td>
				</tr>
				@empty
				<tr>
					<td colspan="5" class="muted">Залов нет — создайте первый.</td>
				</tr>
				@endforelse
			</tbody>
		</table>
	</div>
</div>

@endsection