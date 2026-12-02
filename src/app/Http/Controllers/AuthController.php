<?php
// app/Http/Controllers/AuthController.php
//
// ПРИЧИНА ОШИБКИ: файл AuthController.php есть, но метода showForm() в нём нет
// (видимо, остался старый/обрезанный вариант). Ниже — полный файл, заменяй целиком.
//
// Методы, которые дёргает routes/web.php:
//   showForm()  — GET  /login и /register (одна страница с двумя табами)
//   login()     — POST /login
//   register()  — POST /register
//   logout()    — POST /logout

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    /**
     * Страница входа/регистрации. Табы переключаются на клиенте,
     * поэтому обе ссылки ведут на один и тот же blade.
     */
    public function showForm()
    {
        return view('auth');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'min:2', 'max:100'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'name.required'     => 'Введите имя.',
            'name.min'          => 'Имя слишком короткое.',
            'email.required'    => 'Введите почту.',
            'email.email'       => 'Похоже, в почте опечатка.',
            'email.unique'      => 'Эта почта уже зарегистрирована.',
            'password.required' => 'Введите пароль.',
            'password.min'      => 'Пароль должен быть не короче 8 символов.',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        Log::info('Новый пользователь', ['user_id' => $user->id]);

        return redirect()->route('profile.userProfile');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required'    => 'Введите почту.',
            'email.email'       => 'Похоже, в почте опечатка.',
            'password.required' => 'Введите пароль.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Почта или пароль неверные.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('movies.index'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('movies.index');
    }
}