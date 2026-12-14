<?php

namespace App\Http\Middleware;

use App\Models\Kos;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveKos
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $availableKos = $user->isSuperadmin()
            ? Kos::query()
            : $user->kos();

        if ($request->is('api/*')) {
            $selectedId = $request->header('X-Kos-Id');
            if ($selectedId !== null && (! ctype_digit((string) $selectedId) || (int) $selectedId < 1)) {
                return response()->json(['message' => 'Header X-Kos-Id tidak valid.'], 422);
            }
        } else {
            $selectedId = $request->session()->get('active_kos_id');
        }

        $activeKos = $selectedId
            ? (clone $availableKos)->whereKey($selectedId)->first()
            : null;

        if ($selectedId && ! $activeKos) {
            if ($request->is('api/*')) {
                $kosExists = Kos::query()->whereKey($selectedId)->exists();
                $status = $kosExists && $user->isAdmin() ? 403 : 404;

                return response()->json([
                    'message' => $status === 403
                        ? 'Anda tidak memiliki akses ke kos ini.'
                        : 'Kos tidak ditemukan.',
                ], $status);
            }

            $request->session()->forget('active_kos_id');
        }

        if (! $activeKos) {
            $kosCount = (clone $availableKos)->count();
            if ($request->is('api/*') && $kosCount > 1) {
                return response()->json(['message' => 'Pilih kos melalui header X-Kos-Id.'], 422);
            }

            $activeKos = (clone $availableKos)->orderBy('id')->first();
        }

        if (! $activeKos) {
            if ($request->is('api/*')) {
                return response()->json(['message' => 'Akun ini belum memiliki kos yang dapat dikelola.'], 403);
            }

            return redirect()->route('kos.index')
                ->with('error', 'Pilih atau tambahkan kos untuk melanjutkan.');
        }

        if (! $request->is('api/*')) {
            $request->session()->put('active_kos_id', $activeKos->id);
            view()->share('activeKos', $activeKos);
            view()->share('availableKos', (clone $availableKos)->orderBy('name')->get());
        }

        $request->attributes->set('currentKos', $activeKos);
        $request->attributes->set('currentKosId', (int) $activeKos->id);

        return $next($request);
    }
}
