<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pembatas akses berdasarkan peran. Dipakai di routes/web.php:
 *   EnsureRole::class . ':admin'   |   EnsureRole::class . ':admin,admin_gudang'   |   EnsureRole::class . ':mekanik'
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Akun dinonaktifkan saat sedang login -> keluarkan.
        if ($user && ! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $request->expectsJson()
                ? response()->json(['message' => 'Akun Anda dinonaktifkan.'], 401)
                : redirect('/login');
        }

        if (! $user || ! in_array($user->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Anda tidak memiliki akses ke fitur ini.'], 403);
            }

            return redirect('/');
        }

        return $next($request);
    }
}
