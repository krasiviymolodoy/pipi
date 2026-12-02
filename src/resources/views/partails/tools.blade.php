{{-- resources/views/partails/tools.blade.php --}}
@php
    // Названия месяцев по-русски, чтобы не зависеть от локали сервера
    $months = [1 => 'янв', 'фев', 'мар', 'апр', 'мая', 'июн', 'июл', 'авг', 'сен', 'окт', 'ноя', 'дек'];
    $weekdays = ['вс', 'пн', 'вт', 'ср', 'чт', 'пт', 'сб'];
@endphp

<div class="toolbar">
    <div class="container toolbar-inner">

        <div class="dates-strip">
            @foreach($dates as $date)
                @php
                    $isToday = $date->isToday();
                    $isActive = $date->isSameDay($selectedDate);
                    $dayLabel = $isToday ? 'сегодня' : $weekdays[$date->dayOfWeek];
                @endphp

                <a href="{{ route('movies.index', ['date' => $date->format('Y-m-d')]) }}"
                   class="date-pill {{ $isActive ? 'active' : '' }}">
                    <span class="date-day">{{ $dayLabel }}</span>
                    <span class="date-num">{{ $date->day }} {{ $months[$date->month] }}</span>
                </a>
            @endforeach
        </div>

        <div class="toolbar-controls">
            <button type="button" class="filter-chip" data-filter="pushkin">Пушкинская карта</button>

            <input type="search"
                   class="search-input"
                   id="movieSearch"
                   placeholder="Найти фильм..."
                   aria-label="Поиск фильма">
        </div>

    </div>
</div>