<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperadminAbility
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $token = $user?->currentAccessToken();

        if (! $user?->isSuperadmin() || ! $token?->can('superadmin:manage')) {
            return response()->json([
                'message' => 'Fitur ini hanya dapat diakses oleh superadmin.',
            ], 403);
        }

        return $next($request);
    }
}
