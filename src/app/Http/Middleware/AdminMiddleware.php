<?php
// app/Http/Middleware/AdminMiddleware.php
// Пускает в админку только своих. Подключается в bootstrap/app.php под именем 'admin'.

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_admin) {
            abort(403, 'Этот раздел только для администраторов.');
        }

        return $next($request);
    }
}