{{-- resources/views/partails/header.blade.php --}}
<header class="header">
    <div class="container header-inner">

        <div class="header-left">
            <a href="{{ route('movies.index') }}" class="logo" aria-label="КАДР — на главную">
                <span class="logo-mark" aria-hidden="true"></span>
                <span class="logo-word">КАДР</span>
            </a>

            <nav class="nav">
                <a href="{{ route('movies.index') }}"
                   class="nav-link {{ request()->routeIs('movies.index') ? 'active' : '' }}">Афиша</a>
                <a href="#" class="nav-link">Кинотеатры</a>
                <a href="#" class="nav-link">Спецпоказы</a>
                <a href="#" class="nav-link">Клуб</a>
            </nav>
        </div>

        <div class="header-actions">
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="btn-ghost">Админка</a>
                @endif
                <a href="{{ route('profile.userProfile') }}" class="btn-tickets">{{ auth()->user()->name }}</a>
            @else
                <a href="{{ route('login') }}" class="btn-tickets">Войти</a>
            @endauth
        </div>

    </div>
</header>