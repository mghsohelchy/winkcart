<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Add your aliases here (Laravel 11 style)
        $middleware->alias([
            'is_admin' => \App\Http\Middleware\Admin::class,
            // other aliases...
        ]);
    })
    ->withExceptions(function ($exceptions) {
        //
    })->create();
