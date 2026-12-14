<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        $allowed = $user && collect($roles)->contains(fn (string $role): bool => $user->hasRole($role));

        if (! $allowed) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'Anda tidak memiliki izin untuk mengakses fitur ini.'], 403);
            }

            abort(403);
        }

        if (! $user->is_active) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'Akun ini tidak aktif.'], 403);
            }

            abort(403, 'Akun ini tidak aktif.');
        }

        return $next($request);
    }
}
