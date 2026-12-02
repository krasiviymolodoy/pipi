<?php
// routes/web.php
//
// ПРИЧИНА ОШИБКИ: строка require __DIR__ . '/auth.php';
// Файла routes/auth.php в проекте нет (он появляется только после установки Breeze).
// Убираем require и описываем маршруты входа прямо здесь.
//
// Заодно: афиша доступна и по /, и по /movies — чтобы старые ссылки не ломались.

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HallController as AdminHallController;
use App\Http\Controllers\Admin\MovieController as AdminMovieController;
use App\Http\Controllers\Admin\SessionController as AdminSessionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Афиша и фильм
|--------------------------------------------------------------------------
*/

Route::get('/', [MovieController::class, 'index'])->name('movies.index');
Route::get('/movies', [MovieController::class, 'index'])->name('movies.list');
Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

/*
|--------------------------------------------------------------------------
| Вход / регистрация / выход
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showForm'])->name('register.form');
    Route::post('/register', [AuthController::class, 'register'])->name('register');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Личный кабинет и покупка
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'userProfile'])->name('profile.userProfile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    Route::patch('/profile/settings', [ProfileController::class, 'settings'])->name('profile.settings');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/sessions/{session}/seats', [BookingController::class, 'seats'])->name('booking.seats');
    Route::post('/sessions/{session}/seats', [BookingController::class, 'store'])->name('booking.store');
});

/*
|--------------------------------------------------------------------------
| Админка
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::patch('/tickets/{ticket}/used', [DashboardController::class, 'markUsed'])->name('tickets.used');
        Route::patch('/tickets/{ticket}/cancel', [DashboardController::class, 'cancel'])->name('tickets.cancel');

        Route::resource('movies', AdminMovieController::class)->except(['show', 'create', 'edit']);
        Route::resource('halls', AdminHallController::class)->except(['show', 'create', 'edit']);
        Route::resource('sessions', AdminSessionController::class)->except(['show', 'create', 'edit']);
    });