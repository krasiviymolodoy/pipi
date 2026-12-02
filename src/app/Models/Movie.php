<?php
// app/Models/Movie.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    protected $fillable = [
        'name',
        'length',
        'pushkin_card',
        'banks',
        'poster',
    ];

    protected $casts = [
        'length'       => 'integer',
        'pushkin_card' => 'boolean',
        'banks'        => 'array',
    ];

    public function sessions(): HasMany
    {
        return $this->hasMany(MovieSession::class, 'movie_id');
    }

    /**
     * Название банка для бейджа. Если ключ неизвестный — показываем как есть.
     */
    public function bankLabel(string $code): string
    {
        $banks = config('cinema.banks');

        return $banks[$code] ?? $code;
    }

    /**
     * Готовая ссылка на постер. Раньше эта логика была размазана по blade — теперь в одном месте.
     */
    public function posterUrl(): ?string
    {
        if (empty($this->poster)) {
            return null;
        }

        if (str_starts_with($this->poster, 'http')) {
            return $this->poster;
        }

        return asset('storage/' . $this->poster);
    }

    /**
     * Список банков всегда массив, даже если в базе null.
     */
    public function bankCodes(): array
    {
        return is_array($this->banks) ? $this->banks : [];
    }
}