{{-- СТРАНИЦА ВХОДА / РЕГИСТРАЦИИ --}}
{{-- Классы из auth.css: .auth-body, .auth-header, .auth-wrapper, .auth-card, .auth-tabs ... --}}
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('elephant.svg') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('elephant.svg') }}">
    {{-- сначала style.css (там переменные цветов), потом auth.css --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-body">

    {{-- верхняя полоса: слон слева, ссылка назад справа --}}
    <div class="auth-header">
        <a href="/" class="logo">
            <img src="{{ asset('elephant.svg') }}" alt="GAISHI" class="logo-img">
        </a>
        <a href="/" class="back-link">← Вернуться к афише</a>
    </div>

    {{-- красная карточка по центру --}}
    <div class="auth-wrapper">
        <div class="auth-card">

            {{-- шапка карточки --}}
            <div class="auth-intro">
                <h1 class="auth-title">
                    Киноклуб
                </h1>
                <span class="auth-badge">Создать аккаунт</span>
                <p class="auth-subtitle">
                    Зарегистрируйтесь за 30 секунд и получите доступ к закрытым премьерам
                </p>
            </div>

            {{-- переключатель Вход / Регистрация --}}
            <div class="auth-tabs">
                <button type="button" id="tab-login" class="auth-tab">Вход</button>
                <button type="button" id="tab-register" class="auth-tab active">Регистрация</button>
            </div>

            {{-- ОДНА форма на оба режима. --}}
            {{-- В адресах ниже подставь свои роуты, если они отличаются --}}
            <form id="auth-form" method="POST" action="{{ url('/register') }}"
                  data-login="{{ url('/login') }}" data-register="{{ url('/register') }}"
                  class="auth-form">
                @csrf

                {{-- имя нужно только при регистрации, поэтому прячем классом hidden --}}
                <div class="form-group" id="group-name">
                    <label for="name">Имя</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="auth-input">
                    @error('name')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="email">Электронная почта</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="auth-input">
                    @error('email')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    {{-- label-row: подпись слева, "забыли пароль" справа --}}
                    <div class="label-row">
                        <label for="password">Пароль</label>
                        {{-- при регистрации ссылка не нужна — прячем --}}
                        <a href="#" id="forgot-link" class="forgot-link hidden">Забыли пароль?</a>
                    </div>
                    <input type="password" id="password" name="password" class="auth-input">
                    @error('password')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <button type="submit" id="auth-submit" class="btn-submit">Зарегистрироваться</button>
            </form>

            <div class="auth-footer">
                <a href="/" class="guest-link">Продолжить как гость без регистрации →</a>
            </div>

        </div>
    </div>

<script>
// Переключение вкладок. Всё просто: клик по вкладке меняет классы и текст кнопки.
var tabLogin   = document.getElementById('tab-login');
var tabRegister = document.getElementById('tab-register');
var form       = document.getElementById('auth-form');
var groupName  = document.getElementById('group-name');
var forgotLink = document.getElementById('forgot-link');
var submitBtn  = document.getElementById('auth-submit');

tabLogin.onclick = function () {
    tabLogin.classList.add('active');
    tabRegister.classList.remove('active');
    groupName.classList.add('hidden');     // имя при входе не спрашиваем
    forgotLink.classList.remove('hidden'); // зато предлагаем вспомнить пароль
    submitBtn.textContent = 'Войти';
    form.action = form.dataset.login;      // отправляем на /login
};

tabRegister.onclick = function () {
    tabRegister.classList.add('active');
    tabLogin.classList.remove('active');
    groupName.classList.remove('hidden');
    forgotLink.classList.add('hidden');
    submitBtn.textContent = 'Зарегистрироваться';
    form.action = form.dataset.register;   // отправляем на /register
};
</script>
</body>
</html>