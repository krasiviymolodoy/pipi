<?php
// database/seeders/MovieSeeder.php
//
// ПРИЧИНА ПУСТОЙ АФИШИ: фильмы в базе есть, но контроллер показывает только те,
// у которых есть сеансы на выбранную дату. Таблица movie_sessions была пустой.
// Теперь сеeder САМ создаёт сеансы (без зависимости от команды movies:refresh)
// на 7 дней вперёд — ровно тот диапазон, что в панели дат.
//
// Дополнительно: для СЕГОДНЯ генерируются только будущие сеансы (если уже поздно —
// добавляются поздние слоты), иначе сегодняшняя дата снова оказалась бы пустой.
//
// Запуск:
//   docker compose exec app php artisan db:seed --class=MovieSeeder
//
// Проверка, что данные легли:
//   docker compose exec app php artisan tinker
//   >>> DB::table('movies')->count();          // 14
//   >>> DB::table('halls')->count();           // 4
//   >>> DB::table('movie_sessions')->count();  // ~250+
//   >>> DB::table('movie_sessions')->whereDate('start', today())->count();

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class MovieSeeder extends Seeder
{
    /** Сетка стартов сеансов */
    private const TIME_GRID = ['10:00', '12:30', '15:00', '17:30', '20:00', '22:30'];

    /** Перерыв между сеансами в одном зале, минут */
    private const CLEANUP_MINUTES = 20;

    /** На сколько дней вперёд строить расписание (панель дат = 7 дней) */
    private const DAYS = 7;

    public function run(): void
    {
        // Фильмы и залы — в транзакции
        DB::transaction(function () {
            $this->seedHalls();
            $this->seedMovies();
        });

        // Сеансы — отдельно: даже если тут что-то пойдёт не так, фильмы останутся
        $this->seedSessions();

        $this->report();
    }

    /* ------------------------------------------------------------------ */
    /*  ЗАЛЫ                                                              */
    /* ------------------------------------------------------------------ */

    private function seedHalls(): void
    {
        if (! Schema::hasTable('halls') || DB::table('halls')->count() > 0) {
            return;
        }

        $columns = $this->hallsColumns();

        $halls = [
            ['name' => 'Зал 1', 'seats' => 120],
            ['name' => 'Зал 2', 'seats' => 96],
            ['name' => 'Зал 3', 'seats' => 80],
            ['name' => 'Зал 4', 'seats' => 64],
        ];

        foreach ($halls as $i => $hall) {
            $row = [];

            if (Schema::hasColumn('halls', 'name')) {
                $row['name'] = $hall['name'];
            }

            foreach ($columns as $col) {
                $name = $col['name'];
                if (array_key_exists($name, $row)) {
                    continue;
                }
                if ($col['auto_increment'] || $col['generated']) {
                    continue;
                }
                if ($col['nullable'] || $col['default'] !== null) {
                    continue;
                }
                $row[$name] = $this->valueFor($col, $hall, $i);
            }

            foreach (['created_at', 'updated_at'] as $ts) {
                if (Schema::hasColumn('halls', $ts) && ! array_key_exists($ts, $row)) {
                    $row[$ts] = now();
                }
            }

            DB::table('halls')->insert($row);
        }
    }

    private function valueFor(array $col, array $hall, int $index): mixed
    {
        $type = mb_strtolower($col['data_type']);
        $name = mb_strtolower($col['name']);

        if (in_array($type, ['json', 'jsonb'], true)) {
            return '{}';
        }
        if ($type === 'enum') {
            preg_match_all("/'((?:[^']|'')*)'/", (string) $col['column_type'], $m);
            return $m[1][0] ?? '';
        }
        if ($type === 'set') {
            return '';
        }
        if (in_array($type, ['date', 'datetime', 'timestamp'], true)) {
            return now();
        }
        if ($type === 'time') {
            return '00:00:00';
        }
        if ($type === 'year') {
            return (int) date('Y');
        }
        if (in_array($type, ['int', 'integer', 'bigint', 'smallint', 'mediumint', 'tinyint'], true)) {
            if ($col['column_type'] === 'tinyint(1)') {
                return 0;
            }
            if (str_contains($name, 'chair') || str_contains($name, 'seat') || str_contains($name, 'capacity')) {
                return $hall['seats'];
            }
            if (str_contains($name, 'row')) {
                return 10;
            }
            if (str_contains($name, 'col')) {
                return 12;
            }
            return 0;
        }
        if (in_array($type, ['decimal', 'numeric', 'float', 'double', 'real'], true)) {
            return 0;
        }
        if (str_contains($name, 'uuid')) {
            return (string) Str::uuid();
        }
        if (str_contains($name, 'slug') || str_contains($name, 'code')) {
            return 'hall-' . ($index + 1);
        }

        return '';
    }

    private function hallsColumns(): array
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            $raw = DB::select(
                "SELECT COLUMN_NAME AS name, DATA_TYPE AS data_type, COLUMN_TYPE AS column_type,
                        IS_NULLABLE AS nullable, COLUMN_DEFAULT AS col_default, EXTRA AS extra
                 FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'halls'
                 ORDER BY ORDINAL_POSITION"
            );

            return array_map(static function ($c) {
                $extra = (string) $c->extra;

                return [
                    'name'           => $c->name,
                    'data_type'      => $c->data_type,
                    'column_type'    => $c->column_type,
                    'nullable'       => $c->nullable === 'YES',
                    'default'        => $c->col_default,
                    'auto_increment' => stripos($extra, 'auto_increment') !== false,
                    'generated'      => stripos($extra, 'GENERATED') !== false,
                ];
            }, $raw);
        }

        if (method_exists(Schema::class, 'getColumns')) {
            return array_map(static function (array $c) {
                return [
                    'name'           => $c['name'],
                    'data_type'      => $c['type_name'] ?? $c['type'] ?? 'varchar',
                    'column_type'    => $c['type'] ?? '',
                    'nullable'       => (bool) ($c['nullable'] ?? false),
                    'default'        => $c['default'] ?? null,
                    'auto_increment' => (bool) ($c['auto_increment'] ?? false),
                    'generated'      => false,
                ];
            }, Schema::getColumns('halls'));
        }

        return [];
    }

    /* ------------------------------------------------------------------ */
    /*  ФИЛЬМЫ                                                            */
    /* ------------------------------------------------------------------ */

    private function seedMovies(): void
    {
        $movies = [
            ['name' => 'Пророк. История Александра Пушкина', 'length' => 140, 'pushkin_card' => true,  'banks' => ['sber']],
            ['name' => 'Мастер и Маргарита',                 'length' => 155, 'pushkin_card' => false, 'banks' => ['tbank', 'alfa']],
            ['name' => 'Лёд 3',                              'length' => 130, 'pushkin_card' => true,  'banks' => ['vtb']],
            ['name' => 'Чебурашка 2',                        'length' => 100, 'pushkin_card' => true,  'banks' => ['sber', 'mir']],
            ['name' => 'Волшебник Изумрудного города',       'length' => 110, 'pushkin_card' => true,  'banks' => ['gazprom']],
            ['name' => 'Финист. Первый богатырь',            'length' => 115, 'pushkin_card' => true,  'banks' => ['raiffeisen']],
            ['name' => 'Батя 2. Дед',                        'length' => 90,  'pushkin_card' => false, 'banks' => ['tbank']],
            ['name' => 'Кракен',                             'length' => 125, 'pushkin_card' => false, 'banks' => ['alfa', 'vtb']],
            ['name' => 'Горыныч',                            'length' => 105, 'pushkin_card' => true,  'banks' => ['mir']],
            ['name' => 'Авиатор',                            'length' => 135, 'pushkin_card' => false, 'banks' => ['gazprom']],
            ['name' => 'Денискины рассказы',                 'length' => 95,  'pushkin_card' => true,  'banks' => ['sber']],
            ['name' => 'Август',                             'length' => 120, 'pushkin_card' => false, 'banks' => ['vtb']],
            ['name' => 'Красный шёлк',                       'length' => 118, 'pushkin_card' => false, 'banks' => ['raiffeisen']],
            ['name' => 'Злой город',                         'length' => 128, 'pushkin_card' => true,  'banks' => ['alfa']],
        ];

        foreach ($movies as $movie) {
            DB::table('movies')->updateOrInsert(
                ['name' => $movie['name']],
                [
                    'length'       => $movie['length'],
                    'pushkin_card' => $movie['pushkin_card'],
                    'banks'        => json_encode($movie['banks'], JSON_UNESCAPED_UNICODE),
                    'poster'       => null,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]
            );
        }
    }

    /* ------------------------------------------------------------------ */
    /*  СЕАНСЫ — то, из-за чего афиша была пустой                          */
    /* ------------------------------------------------------------------ */

    private function seedSessions(): void
    {
        $hallIds = DB::table('halls')->orderBy('id')->pluck('id')->all();

        if ($hallIds === []) {
            $this->command?->error('Нет залов — сеансы не созданы.');
            return;
        }

        $movies  = DB::table('movies')->orderBy('id')->get(['id', 'length']);
        $created = 0;

        for ($i = 0; $i < self::DAYS; $i++) {
            $day      = Carbon::today()->addDays($i);
            $dayStart = $day->copy()->startOfDay();
            $dayEnd   = $day->copy()->endOfDay();

            // Чем уже заняты залы в этот день
            $busy = [];
            foreach (
                DB::table('movie_sessions')
                    ->whereIn('hall_id', $hallIds)
                    ->whereBetween('start', [$dayStart, $dayEnd])
                    ->get(['hall_id', 'start', 'finish']) as $r
            ) {
                $busy[$r->hall_id][] = [strtotime($r->start), strtotime($r->finish)];
            }

            $slots = $this->slotsForDay($day);
            if ($slots === []) {
                continue;
            }

            foreach ($movies as $movie) {
                // День по фильму уже заполнен — не трогаем
                $exists = DB::table('movie_sessions')
                    ->where('movie_id', $movie->id)
                    ->whereBetween('start', [$dayStart, $dayEnd])
                    ->exists();

                if ($exists) {
                    continue;
                }

                $seed  = crc32($movie->id . '|' . $day->toDateString());
                $count = min(3 + ($seed % 2), count($slots));
                $order = $day->isToday()
                    ? $slots
                    : $this->rotated($slots, $seed % count($slots));

                $hallPtr = $seed % count($hallIds);

                foreach (array_slice($order, 0, $count) as $time) {
                    $start = $day->copy()->setTimeFromTimeString($time);
                    $end   = $start->copy()->addMinutes((int) $movie->length + self::CLEANUP_MINUTES);

                    for ($h = 0; $h < count($hallIds); $h++) {
                        $hallId = $hallIds[($hallPtr + $h) % count($hallIds)];

                        if ($this->isFree($busy[$hallId] ?? [], $start->timestamp, $end->timestamp)) {
                            DB::table('movie_sessions')->insert([
                                'hall_id'    => $hallId,
                                'movie_id'   => $movie->id,
                                'start'      => $start->toDateTimeString(),
                                'finish'     => $end->toDateTimeString(),
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);

                            $busy[$hallId][] = [$start->timestamp, $end->timestamp];
                            $created++;
                            break;
                        }
                    }
                }
            }
        }

        $this->command?->info("Сеансов создано: {$created}");
    }

    /** Для сегодня — только будущее время, иначе дата снова будет пустой */
    private function slotsForDay(Carbon $day): array
    {
        $slots = self::TIME_GRID;

        if (! $day->isToday()) {
            return $slots;
        }

        $threshold = now()->addMinutes(20);
        $future = [];

        foreach ($slots as $t) {
            if ($day->copy()->setTimeFromTimeString($t)->greaterThan($threshold)) {
                $future[] = $t;
            }
        }

        // Поздний вечер — добавляем ближайшие слоты, чтобы сегодня было что смотреть
        if (count($future) < 2) {
            foreach ([30, 90, 150] as $offset) {
                $m = now()->addMinutes($offset);
                if ($m->isSameDay($day)) {
                    $future[] = $m->format('H:i');
                }
            }
            $future = array_values(array_unique($future));
            sort($future);
        }

        return $future;
    }

    private function rotated(array $arr, int $shift): array
    {
        $n = count($arr);
        if ($n === 0) {
            return [];
        }
        $shift %= $n;

        return array_merge(array_slice($arr, $shift), array_slice($arr, 0, $shift));
    }

    private function isFree(array $intervals, int $start, int $end): bool
    {
        foreach ($intervals as [$s, $e]) {
            if ($start < $e && $end > $s) {
                return false;
            }
        }

        return true;
    }

    /* ------------------------------------------------------------------ */

    private function report(): void
    {
        $this->command?->info('movies:         ' . DB::table('movies')->count());
        $this->command?->info('halls:          ' . DB::table('halls')->count());
        $this->command?->info('movie_sessions: ' . DB::table('movie_sessions')->count());

        for ($i = 0; $i < self::DAYS; $i++) {
            $d = Carbon::today()->addDays($i);
            $c = DB::table('movie_sessions')->whereDate('start', $d->toDateString())->count();
            $this->command?->line('  ' . $d->format('d.m.Y') . ' — сеансов: ' . $c);
        }
    }
}