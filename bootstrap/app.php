<?php

use App\Http\Middleware\Admin;
use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\IsEmailActivation;
use App\Http\Middleware\IsMobileActivation;
use App\Http\Middleware\Localization;
use App\Http\Middleware\SetLocalLanguage;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        using: function () {
            Route::middleware(['api'])
                ->prefix('api')
                ->namespace(config('global.namespace'))
                ->group(base_path('routes/api.php'));

            Route::middleware(['api', 'webhooks'])
                ->prefix('webhooks')
                ->name('webhooks.')
                ->namespace(config('global.namespace'))
                ->group(base_path('routes/webhooks.php'));

            Route::middleware(['web', 'admin', 'auth:admin'])
                ->prefix('admin')
                ->name('admin.')
                ->namespace(config('global.namespace'))
                ->group(base_path('routes/admin.php'));

            Route::middleware('web')
                ->namespace(config('global.namespace'))
                ->group(base_path('routes/web.php'));
        },
        commands: __DIR__ . '/../routes/console.php',

        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin'            => Admin::class,
            'setLocalLanguage' => SetLocalLanguage::class,
            'IsEmailActivation' => IsEmailActivation::class,
            'IsMobileActivation' => IsMobileActivation::class,
            'permission' => CheckPermission::class,
        ]);
        $middleware->group('web', [
            EncryptCookies::class,
            AddQueuedCookiesToResponse::class,
            StartSession::class,
            ShareErrorsFromSession::class,
            ValidateCsrfToken::class,
            SubstituteBindings::class,
            Localization::class,
            SetLocalLanguage::class,
        ]);
        $middleware->group('api', [
            'throttle:api',
            SubstituteBindings::class,
            SetLocalLanguage::class,
        ]);
        $middleware->group('webhooks', [
            'throttle:api',
            SubstituteBindings::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
    })
    ->withEvents(discover: [
        __DIR__.'/../app/Listeners',
    ])
    ->create();
