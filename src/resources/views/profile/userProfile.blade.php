{{-- resources/views/profile/userProfile.blade.php --}}
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ auth()->user()->name }} — Профиль | КАДР</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
</head>
<body>

    @include('partails.header')

    <div class="container">
        <div class="profile-wrapper">
            <div class="profile-layout">

                {{-- Левая колонка --}}
                <aside class="profile-sidebar">
                    <div class="profile-card">
                        <div class="profile-avatar">
                            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <h2 class="profile-name">{{ auth()->user()->name }}</h2>
                        <p class="profile-email">{{ auth()->user()->email }}</p>
                        <span class="profile-badge">С нами {{ auth()->user()->created_at->diffForHumans() }}</span>
                    </div>

                    <nav class="profile-nav">
                        <a href="#info" class="profile-nav-link active">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-6.5 8-6.5s8 2.5 8 6.5"/></svg>
                            Личные данные
                        </a>
                        <a href="#tickets" class="profile-nav-link">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9V7a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a3 3 0 0 0 0 6v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a3 3 0 0 0 0-6z"/></svg>
                            Мои билеты
                        </a>
                        <a href="#security" class="profile-nav-link">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3 5 6v5c0 4.5 3 8.2 7 10 4-1.8 7-5.5 7-10V6l-7-3z"/></svg>
                            Безопасность
                        </a>
                        <a href="#settings" class="profile-nav-link">
                            <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3M4.9 4.9l2.1 2.1m10 10 2.1 2.1m0-14.2-2.1 2.1m-10 10-2.1 2.1"/></svg>
                            Настройки
                        </a>
                    </nav>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-logout">Выйти из аккаунта</button>
                    </form>
                </aside>

                {{-- Правая колонка --}}
                <div class="profile-content">

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    {{-- Личные данные --}}
                    <section id="info" class="profile-section">
                        <h2 class="section-title">Личные данные</h2>

                        <form class="profile-form" method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('PATCH')

                            <div class="form-group">
                                <label for="name">Имя</label>
                                <input class="auth-input" type="text" id="name" name="name"
                                       value="{{ old('name', auth()->user()->name) }}">
                                @error('name')<span class="form-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group">
                                <label for="email">Электронная почта</label>
                                <input class="auth-input" type="email" id="email" name="email"
                                       value="{{ old('email', auth()->user()->email) }}">
                                @error('email')<span class="form-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group">
                                <label for="phone">Телефон</label>
                                <input class="auth-input" type="tel" id="phone" name="phone"
                                       value="{{ old('phone', auth()->user()->phone) }}">
                                @error('phone')<span class="form-error">{{ $message }}</span>@enderror
                            </div>

                            <button type="submit" class="btn-submit">Сохранить изменения</button>
                        </form>
                    </section>

                    {{-- Билеты --}}
                    <section id="tickets" class="profile-section hidden">
                        <h2 class="section-title">Мои билеты</h2>

                        @if($tickets->count() > 0)
                            <div class="tickets-list">
                                @foreach($tickets as $ticket)
                                    <div class="ticket-card">
                                        <div class="ticket-main">
                                            <div class="ticket-movie">{{ $ticket->movie->name ?? 'Фильм удалён' }}</div>

                                            <div class="ticket-info">
                                                <span>📅 {{ $ticket->session->start->format('d.m.Y') }}</span>
                                                <span>🕐 {{ $ticket->session->timeLabel() }}</span>
                                                <span>🎬 {{ $ticket->session->hall->name ?? '—' }}</span>
                                                <span>💺 {{ $ticket->seatLabel() }}</span>
                                            </div>

                                            <div class="ticket-info">
                                                <span>{{ $ticket->paymentLabel() }} · {{ $ticket->price }} ₽</span>
                                            </div>
                                        </div>

                                        <span class="ticket-status status-{{ $ticket->status }}">
                                            {{ $ticket->statusLabel() }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="tickets-empty">
                                <div class="empty-icon">🎟</div>
                                <h3>У вас пока нет билетов</h3>
                                <p>Выберите фильм на афише и купите билет</p>
                                <a href="{{ route('movies.index') }}">Перейти к афише</a>
                            </div>
                        @endif
                    </section>

                    {{-- Безопасность --}}
                    <section id="security" class="profile-section hidden">
                        <h2 class="section-title">Смена пароля</h2>

                        <form class="profile-form" method="POST" action="{{ route('profile.password') }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="current_password">Текущий пароль</label>
                                <input class="auth-input" type="password" id="current_password" name="current_password">
                                @error('current_password')<span class="form-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group">
                                <label for="new_password">Новый пароль</label>
                                <input class="auth-input" type="password" id="new_password" name="new_password">
                                @error('new_password')<span class="form-error">{{ $message }}</span>@enderror
                            </div>

                            <div class="form-group">
                                <label for="new_password_confirmation">Повторите новый пароль</label>
                                <input class="auth-input" type="password" id="new_password_confirmation" name="new_password_confirmation">
                            </div>

                            <button type="submit" class="btn-submit">Сменить пароль</button>
                        </form>
                    </section>

                    {{-- Настройки --}}
                    <section id="settings" class="profile-section hidden">
                        <h2 class="section-title">Настройки уведомлений</h2>

                        <form class="profile-form" method="POST" action="{{ route('profile.settings') }}">
                            @csrf
                            @method('PATCH')

                            <div class="checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="email_notifications" value="1"
                                        {{ auth()->user()->email_notifications ? 'checked' : '' }}>
                                    Получать уведомления о новых фильмах на email
                                </label>

                                <label class="checkbox-label">
                                    <input type="checkbox" name="push_notifications" value="1"
                                        {{ auth()->user()->push_notifications ? 'checked' : '' }}>
                                    Push-уведомления о скидках и акциях
                                </label>

                                <label class="checkbox-label">
                                    <input type="checkbox" name="newsletter" value="1"
                                        {{ auth()->user()->newsletter ? 'checked' : '' }}>
                                    Еженедельная рассылка с новинками
                                </label>
                            </div>

                            <button type="submit" class="btn-submit">Сохранить настройки</button>
                        </form>

                        <div class="danger-zone">
                            <h3 class="danger-title">Опасная зона</h3>
                            <p class="danger-text">Удаление аккаунта нельзя отменить. Все ваши данные будут удалены навсегда.</p>

                            <form method="POST" action="{{ route('profile.destroy') }}"
                                  onsubmit="return confirm('Удалить аккаунт навсегда?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Удалить аккаунт</button>
                            </form>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </div>

    <script>
        // Переключение разделов профиля. Просто и без библиотек.
        (function () {
            var links = document.querySelectorAll('.profile-nav-link');
            var ids = ['info', 'tickets', 'security', 'settings'];

            function openSection(id) {
                links.forEach(function (link) {
                    link.classList.toggle('active', link.getAttribute('href') === '#' + id);
                });

                ids.forEach(function (name) {
                    var block = document.getElementById(name);
                    if (block) {
                        block.classList.toggle('hidden', name !== id);
                    }
                });
            }

            links.forEach(function (link) {
                link.addEventListener('click', function (event) {
                    event.preventDefault();
                    var id = link.getAttribute('href').slice(1);
                    openSection(id);
                    history.replaceState(null, '', '#' + id);
                });
            });

            // Если пришли по ссылке #tickets после покупки — сразу открываем билеты
            var fromUrl = location.hash.slice(1);
            openSection(ids.indexOf(fromUrl) !== -1 ? fromUrl : 'info');
        })();
    </script>

</body>
</html>