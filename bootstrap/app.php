<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Trust Proxies
        $middleware->trustProxies(at: '*');

        // Route middleware alias
        $middleware->alias([
            'admin'            => \App\Http\Middleware\AdminMiddleware::class,
            'security'         => \App\Http\Middleware\SecurityHeaders::class,
            'throttle.uploads' => \App\Http\Middleware\ThrottleFileUploads::class,
        ]);

        // Global middleware - Spatie CSP (menggantikan CSP manual di SecurityHeaders)
        $middleware->append(\Spatie\Csp\AddCspHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })
    ->create();