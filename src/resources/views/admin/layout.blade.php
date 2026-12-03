{{-- resources/views/admin/layout.blade.php --}}
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Админка') — КАДР</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
</head>
<body>

    @include('partails.header')

    <div class="admin-shell">

        <aside class="admin-side">
            <nav class="admin-nav">
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Обзор и билеты</a>
                <a href="{{ route('admin.movies.index') }}"
                   class="{{ request()->routeIs('admin.movies.*') ? 'active' : '' }}">Фильмы</a>
                <a href="{{ route('admin.halls.index') }}"
                   class="{{ request()->routeIs('admin.halls.*') ? 'active' : '' }}">Кинозалы</a>
                <a href="{{ route('admin.sessions.index') }}"
                   class="{{ request()->routeIs('admin.sessions.*') ? 'active' : '' }}">Сеансы</a>
                <a href="{{ route('movies.index') }}">← На сайт</a>
            </nav>
        </aside>

        <main class="admin-main">
            @if(session('success'))
                <div class="alert ok">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert err">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </main>

    </div>

</body>
</html>