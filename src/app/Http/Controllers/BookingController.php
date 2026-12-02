<?php
// app/Http/Controllers/BookingController.php
// Выбор мест и покупка. Логику покупки не держим тут — она в BookingService.

namespace App\Http\Controllers;

use App\Exceptions\BookingException;
use App\Models\MovieSession;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function __construct(private BookingService $booking)
    {
    }

    /**
     * Схема зала.
     */
    public function seats(MovieSession $session)
    {
        $session->load('movie', 'hall');

        if (! $session->hall) {
            abort(404, 'У сеанса не настроен зал.');
        }

        return view('booking.seats', [
            'session' => $session,
            'taken'   => $session->takenSeats(),
            'maxTickets' => config('cinema.max_tickets'),
        ]);
    }

    /**
     * Покупка.
     */
    public function store(Request $request, MovieSession $session)
    {
        $data = $request->validate([
            'seats'   => ['required', 'array'],
            'seats.*' => ['string'],
            'payment' => ['nullable', 'in:card,pushkin'],
        ], [
            'seats.required' => 'Выберите хотя бы одно место.',
        ]);

        $session->load('movie');

        // Пушкинской картой можно платить только за разрешённые фильмы
        $payment = 'card';
        $wantedPushkin = ($data['payment'] ?? 'card') === 'pushkin';

        if ($wantedPushkin && $session->movie && $session->movie->pushkin_card) {
            $payment = 'pushkin';
        }

        try {
            $tickets = $this->booking->buy(
                $request->user(),
                $session,
                $data['seats'],
                $payment
            );
        } catch (BookingException $e) {
            return back()
                ->withInput()
                ->withErrors(['seats' => $e->getMessage()]);
        }

        return redirect(route('profile.userProfile') . '#tickets')
            ->with('success', 'Готово! Куплено билетов: ' . count($tickets));
    }
}