<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\VerifyPortalSyncToken;
use Illuminate\Auth\AuthenticationException;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {

        // ✅ Alias your custom middleware
        $middleware->alias([
            'check.permission' => \App\Http\Middleware\CheckPermission::class,
            'portal.sync.token' => \App\Http\Middleware\VerifyPortalSyncToken::class,
        ]);

    })

    ->withExceptions(function (Exceptions $exceptions): void {

       $exceptions->render(function (AuthenticationException $e, $request) {

    if ($request->is('api/*')) {
        return response()->json([
            'status' => false,
            'message' => 'Unauthenticated'
        ], 401);
    }

    return redirect()->route('login');
});

    })

    ->create();