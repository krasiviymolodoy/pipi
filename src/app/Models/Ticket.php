<?php
// app/Models/Ticket.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Ticket extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'seat_row',
        'seat_col',
        'price',
        'payment',
        'status',
    ];

    protected $casts = [
        'seat_row' => 'integer',
        'seat_col' => 'integer',
        'price'    => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(MovieSession::class, 'session_id');
    }

    /**
     * Фильм достаём через сеанс — отдельного movie_id в билете нет.
     */
    public function movie(): HasOneThrough
    {
        return $this->hasOneThrough(
            Movie::class,
            MovieSession::class,
            'id',        // ключ на movie_sessions
            'id',        // ключ на movies
            'session_id',// локальный ключ билета
            'movie_id'   // ключ сеанса на фильм
        );
    }

    public function seatLabel(): string
    {
        return 'Ряд ' . $this->seat_row . ', место ' . $this->seat_col;
    }

    public function statusLabel(): string
    {
        $statuses = config('cinema.statuses');

        return $statuses[$this->status] ?? $this->status;
    }

    public function paymentLabel(): string
    {
        return $this->payment === 'pushkin' ? 'Пушкинская карта' : 'Банковская карта';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}