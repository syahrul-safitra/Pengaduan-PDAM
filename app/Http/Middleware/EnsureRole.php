<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi akses route berdasarkan peran pengguna.
 * Contoh pemakaian: ->middleware('role:admin')
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Akun yang dinonaktifkan admin langsung dikeluarkan.
        if (! $user->is_active) {
            auth()->logout();

            return redirect()->route('login')->withErrors(['login' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi petugas PDAM.']);
        }

        return $next($request);
    }
}
