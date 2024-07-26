<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;


return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        using: function () {
            Route::middleware(['api', 'throttle:api'])
                ->prefix('api')
                ->namespace(config('global.namespace'))
                ->group(base_path('routes/api.php'));

            Route::middleware(['api', 'throttle:api'])
                ->prefix('webhooks')
                ->name('webhooks.')
                ->namespace(config('global.namespace'))
                ->group(base_path('routes/webhooks.php'));

            Route::middleware('web')
                ->namespace(config('global.namespace'))
                ->group(base_path('routes/web.php'));
        },
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
