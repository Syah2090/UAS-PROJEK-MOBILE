<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            RateLimiter::for('api', function (Request $request) {
                return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
            });

            RateLimiter::for('auth', function (Request $request) {
                return Limit::perMinute(10)->by($request->ip());
            });

            RateLimiter::for('export', function (Request $request) {
                return Limit::perMinute(5)->by($request->user()?->id ?: $request->ip());
            });

            Route::middleware('api')->prefix('api/v1')->group(function () {
                require base_path('routes/api.php');
            });
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
         $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'throttle:api' => \Illuminate\Http\Middleware\ThrottleRequests::class.':api',
            'throttle:auth' => \Illuminate\Http\Middleware\ThrottleRequests::class.':auth',
            'throttle:export' => \Illuminate\Http\Middleware\ThrottleRequests::class.':export',
        ]);

        $middleware->api(prepend: [
            \Illuminate\Http\Middleware\HandleCors::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

    
