<?php
// app/Models/MovieSession.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MovieSession extends Model
{
    protected $table = 'movie_sessions';

    protected $fillable = [
        'movie_id',
        'hall_id',
        'start',
        'finish',
        'price',
    ];

    protected $casts = [
        'start'  => 'datetime',
        'finish' => 'datetime',
        'price'  => 'integer',
    ];

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class, 'movie_id');
    }

    public function hall(): BelongsTo
    {
        return $this->belongsTo(Hall::class, 'hall_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'session_id');
    }

    /**
     * Занятые места списком "ряд-место". Отменённые билеты место освобождают.
     */
    public function takenSeats(): array
    {
        $tickets = $this->tickets()
            ->where('status', '!=', 'cancelled')
            ->get(['seat_row', 'seat_col']);

        $seats = [];
        foreach ($tickets as $ticket) {
            $seats[] = $ticket->seat_row . '-' . $ticket->seat_col;
        }

        return $seats;
    }

    public function soldCount(): int
    {
        return count($this->takenSeats());
    }

    public function freeCount(): int
    {
        $capacity = $this->hall ? $this->hall->capacity() : 0;

        return max(0, $capacity - $this->soldCount());
    }

    public function timeLabel(): string
    {
        return $this->start ? $this->start->format('H:i') : '';
    }
}