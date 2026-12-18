<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    
    ->withCommands([
    app_path('Console/Commands'),
    ])

    

    
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectTo(
            guests: '/login',
            users: '/dashboard'
        );

        $middleware->alias([
            'module'         => \App\Http\Middleware\CheckCompanyModule::class,
            'single.session' => \App\Http\Middleware\EnsureSingleSession::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\EnsureSingleSession::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
