<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Akses ditolak. Silakan masuk terlebih dahulu.');
        }

        if ($user->is_active === false) {
            auth()->logout();
            abort(403, 'Akun Anda sedang dinonaktifkan oleh Administrator.');
        }

        if (! $user->hasRole(...$roles)) {
            abort(403, 'Akses ditolak. Peran Anda ('.$user->roleLabel().') tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
