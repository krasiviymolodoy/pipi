{{-- resources/views/admin/dashboard.blade.php --}}
@extends('admin.layout')
@section('title', 'Обзор')

@section('content')

    <div class="admin-stats">
        <div class="stat-card">
            <div class="stat-value">{{ $stats['movies'] }}</div>
            <div class="stat-label">Фильмов в базе</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $stats['sessions'] }}</div>
            <div class="stat-label">Сеансов сегодня</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ $stats['tickets'] }}</div>
            <div class="stat-label">Активных билетов</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ number_format($stats['revenue'], 0, '', ' ') }} ₽</div>
            <div class="stat-label">Выручка</div>
        </div>
    </div>

    <div class="admin-panel">
        <div class="admin-head">
            <h1 class="admin-title">Билеты</h1>

            <div class="row-actions">
                <a href="{{ route('admin.dashboard') }}" class="btn-pill small {{ !$status ? 'primary' : '' }}">Все</a>
                <a href="{{ route('admin.dashboard', ['status' => 'active']) }}" class="btn-pill small {{ $status === 'active' ? 'primary' : '' }}">Активные</a>
                <a href="{{ route('admin.dashboard', ['status' => 'used']) }}" class="btn-pill small {{ $status === 'used' ? 'primary' : '' }}">Использованные</a>
                <a href="{{ route('admin.dashboard', ['status' => 'cancelled']) }}" class="btn-pill small {{ $status === 'cancelled' ? 'primary' : '' }}">Отменённые</a>
            </div>
        </div>

        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th><th>Зритель</th><th>Фильм</th><th>Сеанс</th><th>Зал</th><th>Место</th><th>Оплата</th><th>Статус</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td class="muted">{{ $ticket->id }}</td>
                            <td>{{ $ticket->user->name ?? '—' }}</td>
                            <td>{{ $ticket->movie->name ?? '—' }}</td>
                            <td class="muted">{{ $ticket->session->start->format('d.m.Y H:i') }}</td>
                            <td class="muted">{{ $ticket->session->hall->name ?? '—' }}</td>
                            <td>{{ $ticket->seatLabel() }}</td>
                            <td class="muted">{{ $ticket->paymentLabel() }} · {{ $ticket->price }} ₽</td>
                            <td><span class="ticket-status status-{{ $ticket->status }}">{{ $ticket->statusLabel() }}</span></td>
                            <td>
                                @if($ticket->isActive())
                                    <div class="row-actions">
                                        <form method="POST" action="{{ route('admin.tickets.used', $ticket) }}">
                                            @csrf @method('PATCH')
                                            <button class="btn-pill small" type="submit">Погасить</button>
                                        </form>

                                        <form method="POST" action="{{ route('admin.tickets.cancel', $ticket) }}"
                                              onsubmit="return confirm('Отменить билет и освободить место?')">
                                            @csrf @method('PATCH')
                                            <button class="btn-pill small danger" type="submit">Отменить</button>
                                        </form>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="muted">Билетов пока нет.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $tickets->links('partails.pagination') }}
    </div>

@endsection