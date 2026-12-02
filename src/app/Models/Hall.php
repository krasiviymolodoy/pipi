<?php
// app/Models/Hall.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hall extends Model
{
    protected $fillable = [
        'name',
        'stat_chair',
    ];

    protected $casts = [
        'stat_chair' => 'array',
    ];

    public function sessions(): HasMany
    {
        return $this->hasMany(MovieSession::class, 'hall_id');
    }

    /**
     * Количество рядов. Берём из JSON, если пусто — из конфига.
     */
    public function rowsCount(): int
    {
        $rows = $this->stat_chair['rows'] ?? config('cinema.default_rows');

        return max(1, (int) $rows);
    }

    public function colsCount(): int
    {
        $cols = $this->stat_chair['cols'] ?? config('cinema.default_cols');

        return max(1, (int) $cols);
    }

    public function capacity(): int
    {
        return $this->rowsCount() * $this->colsCount();
    }
}