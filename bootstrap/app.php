<?php

use App\Http\Middleware\EnsureActiveKos;
use App\Http\Middleware\EnsureSuperadminAbility;
use App\Http\Middleware\EnsureUserHasRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'active-kos' => EnsureActiveKos::class,
            'role' => EnsureUserHasRole::class,
            'superadmin-ability' => EnsureSuperadminAbility::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (PostTooLargeException $exception, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'Ukuran request terlalu besar. Ukuran foto maksimal 2 MB.',
                ], 413);
            }
        });
    })->create();
