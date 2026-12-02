<?php
// app/Http/Controllers/ProfileController.php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function userProfile(Request $request)
    {
        $tickets = Ticket::query()
            ->with(['session.movie', 'session.hall'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('profile.userProfile', [
            'tickets' => $tickets,
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'  => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
        ], [
            'name.required'  => 'Введите имя.',
            'name.min'       => 'Имя слишком короткое.',
            'email.required' => 'Введите почту.',
            'email.email'    => 'Похоже, в почте опечатка.',
            'email.unique'   => 'Эта почта уже занята.',
        ]);

        $user->update($data);

        return back()->with('success', 'Данные сохранены.');
    }

    public function password(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password'     => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required'         => 'Введите текущий пароль.',
            'current_password.current_password' => 'Текущий пароль неверный.',
            'new_password.required'             => 'Введите новый пароль.',
            'new_password.min'                  => 'Минимум 8 символов.',
            'new_password.confirmed'            => 'Пароли не совпадают.',
        ]);

        $request->user()->update([
            'password' => Hash::make($request->input('new_password')),
        ]);

        Log::info('Пользователь сменил пароль', ['user_id' => $request->user()->id]);

        return back()->with('success', 'Пароль обновлён.');
    }

    public function settings(Request $request)
    {
        $request->user()->update([
            'email_notifications' => $request->boolean('email_notifications'),
            'push_notifications'  => $request->boolean('push_notifications'),
            'newsletter'          => $request->boolean('newsletter'),
        ]);

        return back()->with('success', 'Настройки сохранены.');
    }

    public function destroy(Request $request)
    {
        $user = $request->user();

        Log::info('Аккаунт удалён', ['user_id' => $user->id]);

        auth()->logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Аккаунт удалён.');
    }
}