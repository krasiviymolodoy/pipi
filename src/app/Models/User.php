<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'email_notifications',
        'push_notifications',
        'newsletter',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at'   => 'datetime',
        'is_admin'            => 'boolean',
        'email_notifications' => 'boolean',
        'push_notifications'  => 'boolean',
        'newsletter'          => 'boolean',
    ];

    // Флаг админа выставляем вручную, через mass assignment его менять нельзя
    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}