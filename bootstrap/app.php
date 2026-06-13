<?php

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\SecurityHeaders;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request as HttpRequest;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withProviders([
        AppServiceProvider::class,
    ])
    ->withMiddleware(function (Middleware $middleware): void {
        if (filled(env('TRUSTED_PROXIES'))) {
            $middleware->trustProxies(
                at: env('TRUSTED_PROXIES'),
                headers: HttpRequest::HEADER_X_FORWARDED_FOR
                    | HttpRequest::HEADER_X_FORWARDED_HOST
                    | HttpRequest::HEADER_X_FORWARDED_PORT
                    | HttpRequest::HEADER_X_FORWARDED_PROTO
                    | HttpRequest::HEADER_X_FORWARDED_PREFIX
            );
        }

        $middleware->web(append: [
            SecurityHeaders::class,
        ]);

        $middleware->alias([
            'role' => EnsureUserHasRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
