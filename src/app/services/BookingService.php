<?php
// app/Services/BookingService.php
//
// Вся логика покупки вынесена сюда. Контроллер только валидирует и вызывает buy().
// Плюс: логику можно переиспользовать (например, в API) и легко покрыть тестами.

namespace App\Services;

use App\Exceptions\BookingException;
use App\Models\MovieSession;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BookingService
{
    /**
     * Покупает билеты на сеанс.
     *
     * @param  array  $seats   массив строк вида "3-7" (ряд-место)
     * @return Ticket[]        созданные билеты
     *
     * @throws BookingException
     */
    public function buy(User $user, MovieSession $session, array $seats, string $payment): array
    {
        $seats = array_values(array_unique($seats));

        $this->checkLimit($seats);
        $this->checkSeatsExist($session, $seats);

        $maxTickets = config('cinema.max_tickets');

        Log::info('Покупка началась', [
            'user_id'    => $user->id,
            'session_id' => $session->id,
            'seats'      => $seats,
            'payment'    => $payment,
        ]);

        try {
            $tickets = DB::transaction(function () use ($user, $session, $seats, $payment) {

                // Блокируем строку сеанса. Пока транзакция не закончится,
                // вторая покупка этого же сеанса будет ждать своей очереди.
                MovieSession::where('id', $session->id)->lockForUpdate()->first();

                // Занятые места читаем уже внутри транзакции — иначе гонка
                $taken = $session->takenSeats();

                foreach ($seats as $seat) {
                    if (in_array($seat, $taken, true)) {
                        [$row, $col] = explode('-', $seat);
                        throw new BookingException("Ряд {$row}, место {$col} уже купили. Обновите схему зала.");
                    }
                }

                $created = [];

                foreach ($seats as $seat) {
                    [$row, $col] = explode('-', $seat);

                    $created[] = Ticket::create([
                        'user_id'    => $user->id,
                        'session_id' => $session->id,
                        'seat_row'   => (int) $row,
                        'seat_col'   => (int) $col,
                        'price'      => $session->price,
                        'payment'    => $payment,
                        'status'     => 'active',
                    ]);
                }

                return $created;
            });
        } catch (BookingException $e) {
            // Это ожидаемая ошибка (место заняли) — просто пробрасываем наверх
            Log::warning('Покупка отклонена', ['reason' => $e->getMessage()]);
            throw $e;
        } catch (\Throwable $e) {
            // А это уже что-то неожиданное — пишем в лог целиком
            Log::error('Покупка упала', [
                'session_id' => $session->id,
                'error'      => $e->getMessage(),
            ]);

            throw new BookingException('Не удалось оформить билеты. Попробуйте ещё раз.');
        }

        Log::info('Покупка готова', [
            'session_id' => $session->id,
            'count'      => count($tickets),
        ]);

        return $tickets;
    }

    private function checkLimit(array $seats): void
    {
        $max = config('cinema.max_tickets');

        if (count($seats) === 0) {
            throw new BookingException('Выберите хотя бы одно место.');
        }

        if (count($seats) > $max) {
            throw new BookingException("За один раз можно купить не больше {$max} билетов.");
        }
    }

    /**
     * Проверяем, что места вообще есть в схеме зала.
     */
    private function checkSeatsExist(MovieSession $session, array $seats): void
    {
        $hall = $session->hall;

        if (! $hall) {
            throw new BookingException('У сеанса не указан зал.');
        }

        $rows = $hall->rowsCount();
        $cols = $hall->colsCount();

        foreach ($seats as $seat) {
            if (! preg_match('/^\d{1,3}-\d{1,3}$/', $seat)) {
                throw new BookingException('Неверный формат места.');
            }

            [$row, $col] = array_map('intval', explode('-', $seat));

            if ($row < 1 || $row > $rows || $col < 1 || $col > $cols) {
                throw new BookingException("Места {$row}-{$col} в этом зале нет.");
            }
        }
    }
}