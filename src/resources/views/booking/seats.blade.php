{{-- resources/views/booking/seats.blade.php --}}
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Выбор мест — КАДР</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
</head>
<body>

    @include('partails.header')

    <div class="booking-page">

        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('booking.store', $session) }}" id="bookingForm">
            @csrf

            <div class="booking-layout">

                {{-- Схема зала --}}
                <div class="hall-panel">
                    <div class="screen"></div>
                    <div class="screen-label">Экран</div>

                    <div class="seats-scroll">
                        <div class="seats" id="seats"
                             data-price="{{ $session->price }}"
                             data-max="{{ $maxTickets }}">

                            @for($row = 1; $row <= $session->hall->rowsCount(); $row++)
                                <div class="seat-row">
                                    <span class="row-num">{{ $row }}</span>

                                    <div class="seat-line">
                                        @for($col = 1; $col <= $session->hall->colsCount(); $col++)
                                            @php
                                                $key = $row . '-' . $col;
                                                $isTaken = in_array($key, $taken, true);
                                            @endphp

                                            <button type="button"
                                                    class="seat"
                                                    data-seat="{{ $key }}"
                                                    data-row="{{ $row }}"
                                                    data-col="{{ $col }}"
                                                    @disabled($isTaken)
                                                    aria-label="Ряд {{ $row }}, место {{ $col }}"></button>
                                        @endfor
                                    </div>

                                    <span class="row-num">{{ $row }}</span>
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="legend">
                        <span><i class="legend-free"></i>Свободно</span>
                        <span><i class="legend-selected"></i>Выбрано</span>
                        <span><i class="legend-taken"></i>Занято</span>
                    </div>
                </div>

                {{-- Итог заказа --}}
                <aside class="summary">
                    <h2>{{ $session->movie->name }}</h2>
                    <p class="summary-sub">
                        {{ $session->hall->name }} ·
                        {{ $session->start->format('d.m.Y') }} ·
                        {{ $session->timeLabel() }}
                    </p>

                    <div class="chosen" id="chosen"></div>

                    <div class="summary-line">
                        <span>Билетов</span>
                        <b id="ticketsCount">0</b>
                    </div>
                    <div class="summary-line">
                        <span>Цена за билет</span>
                        <b>{{ $session->price }} ₽</b>
                    </div>

                    @if($session->movie->pushkin_card)
                        <label class="check-option">
                            <input type="checkbox" name="payment" value="pushkin">
                            Оплатить Пушкинской картой
                        </label>
                    @endif

                    <div class="summary-total">
                        <span>Итого</span>
                        <b id="totalPrice">0 ₽</b>
                    </div>

                    {{-- Сюда JS складывает скрытые input с выбранными местами --}}
                    <div id="seatInputs"></div>

                    <button type="submit" class="buy-btn" id="buyButton" disabled>Купить билеты</button>
                </aside>

            </div>
        </form>
    </div>

    <script src="{{ asset('js/booking.js') }}" defer></script>
</body>
</html>