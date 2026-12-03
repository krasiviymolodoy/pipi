<?php
// database/seeders/SessionSeeder.php
//
// Заполняет расписание на 7 дней вперёд.
// В каждом зале сеансы идут подряд: конец предыдущего + 15 минут перерыв.
// Фильмы чередуются, поэтому на каждый день попадает свой набор.
//
// Запуск: php artisan db:seed --class=SessionSeeder

namespace Database\Seeders;

use App\Models\Hall;
use App\Models\Movie;
use App\Models\MovieSession;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SessionSeeder extends Seeder
{
    public function run(): void
    {
        $movies = Movie::orderBy('id')->get();
        $halls  = Hall::orderBy('id')->get();

        if ($movies->isEmpty() || $halls->isEmpty()) {
            $this->command->warn('Сначала добавьте фильмы и залы.');
            return;
        }

        $index = 0;
        $created = 0;

        for ($day = 0; $day < 7; $day++) {
            $date = Carbon::today()->addDays($day);

            foreach ($halls as $hall) {
                $alreadyBusy = MovieSession::where('hall_id', $hall->id)
                    ->whereDate('start', $date)
                    ->exists();

                if ($alreadyBusy) {
                    continue;
                }

                $start = $date->copy()->setTime(10, 0);

                while ($start->hour < 22) {
                    $movie = $movies[$index % $movies->count()];
                    $index++;

                    // 15 минут рекламы перед фильмом
                    $finish = $start->copy()->addMinutes($movie->length + 15);

                    MovieSession::create([
                        'movie_id' => $movie->id,
                        'hall_id'  => $hall->id,
                        'start'    => $start,
                        'finish'   => $finish,
                        'price'    => $start->hour < 15 ? 300 : 450,
                    ]);

                    $created++;

                    $start = $finish->copy()->addMinutes(15);
                }
            }
        }

        $this->command->info('Создано сеансов: ' . $created);
    }
}