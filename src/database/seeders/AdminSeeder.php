<?php

// Запуск: php artisan db:seed --class=AdminSeeder

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'admin@mail.com']);

        $admin->name = 'Администратор';
        $admin->password = Hash::make('admin');
        $admin->is_admin = true;

        $admin->save();
    }
}