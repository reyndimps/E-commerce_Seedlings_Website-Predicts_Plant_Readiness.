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
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'customer-only' => \App\Http\Middleware\CustomerOnlyMiddleware::class,
            'authenticated-only' => \App\Http\Middleware\AuthenticatedOnlyMiddleware::class,
            'no-cache' => \App\Http\Middleware\NoCache::class,
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        ]);
        // Ensure browser never caches authenticated pages; prevents back-button access after logout
        $middleware->appendToGroup('web', \App\Http\Middleware\NoCache::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
