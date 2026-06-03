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
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(App\Http\Middleware\TrustProxies::class);
        $middleware->append(App\Http\Middleware\SetLocale::class);
        $middleware->append(App\Http\Middleware\SecurityHeaders::class);
        $middleware->append(App\Http\Middleware\TrackAffiliate::class);
        $middleware->append(App\Http\Middleware\TrackPageView::class);
        $middleware->redirectGuestsTo(fn () => route('login', ['locale' => app()->getLocale()], absolute: false));
        $middleware->redirectUsersTo(fn () => route('dashboard', ['locale' => app()->getLocale()], absolute: false));
        $middleware->alias([
            'purchased' => App\Http\Middleware\EnsureProductPurchased::class,
            'apikey' => App\Http\Middleware\VerifyApiKey::class,
            'admin' => App\Http\Middleware\IsAdmin::class,
            'terms' => App\Http\Middleware\EnsureTermsAccepted::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
