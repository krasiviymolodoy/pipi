<?php
// Здесь только обзор админки и работа с билетами

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\MovieSession;
use App\Models\Ticket;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = Ticket::with(['session.movie', 'session.hall', 'user']);

        if (in_array($status, ['active', 'used', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        $tickets = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'movies'   => Movie::count(),
            'sessions' => MovieSession::whereDate('start', today())->count(),
            'tickets'  => Ticket::where('status', 'active')->count(),
            'revenue'  => (int) Ticket::where('status', '!=', 'cancelled')->sum('price'),
        ];

        return view('admin.dashboard', [
            'tickets' => $tickets,
            'stats'   => $stats,
            'status'  => $status,
        ]);
    }

    /**
     * Погасить билет на входе.
     */
    public function markUsed(Ticket $ticket)
    {
        if (! $ticket->isActive()) {
            return back()->withErrors(['ticket' => 'Этот билет уже не активен.']);
        }

        $ticket->update(['status' => 'used']);

        return back()->with('success', 'Билет погашен.');
    }

    /**
     * Отменить билет — место снова становится свободным.
     */
    public function cancel(Ticket $ticket)
    {
        if ($ticket->status === 'cancelled') {
            return back()->withErrors(['ticket' => 'Билет уже отменён.']);
        }

        $ticket->update(['status' => 'cancelled']);

        return back()->with('success', 'Билет отменён, место свободно.');
    }
}