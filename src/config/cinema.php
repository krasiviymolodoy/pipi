<?php
// config/cinema.php
//
// КУДА КЛАСТЬ: в уже существующую папку config/ — рядом с app.php, database.php и т.д.
// Итоговый путь: config/cinema.php
//
// После создания обязательно:
//   php artisan config:clear
//
// читается потом везде через config('cinema.max_tickets') и т.п.

return [

    'name' => 'КАДР',

    // Сколько мест можно купить за один раз
    'max_tickets' => (int) env('CINEMA_MAX_TICKETS', 6),

    // Цена по умолчанию для нового сеанса
    'default_price' => (int) env('CINEMA_DEFAULT_PRICE', 350),

    // Схема зала, если в halls.stat_chair пусто
    'default_rows' => 8,
    'default_cols' => 12,

    // Реклама перед фильмом — прибавляем к длительности при расчёте конца сеанса
    'trailer_minutes' => 15,

    // Сколько дней показываем в полосе дат на афише
    'days_in_strip' => 7,

    // Банки для кэшбэка. Ключ = то, что лежит в movies.banks
    'banks' => [
        'sber'       => 'Сбер',
        'tbank'      => 'Т-Банк',
        'vtb'        => 'ВТБ',
        'alfa'       => 'Альфа',
        'gazprom'    => 'Газпром',
        'raiffeisen' => 'Райф',
        'mir'        => 'МИР',
    ],

    'statuses' => [
        'active'    => 'Активен',
        'used'      => 'Использован',
        'cancelled' => 'Отменён',
    ],
];