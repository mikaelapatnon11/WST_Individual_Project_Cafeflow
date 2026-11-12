<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/web.php',
        // Default API routes are disabled; we register versioned routes below.
        commands: __DIR__.'/../routes/console.php',
        health: '/up',

        // Register versioned API routes
        then: function () {
            // Version 1 of the API: every URL starts with /api/v1
            Route::middleware('api')
                ->prefix('api/v1')
                ->group(base_path('routes/api_v1.php'));

            // Future versions are registered the same way:
            // Route::middleware('api')
            //     ->prefix('api/v2')
            //     ->group(base_path('routes/api_v2.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
    // API requests should not redirect to a login page
    $middleware->redirectGuestsTo(function (Request $request) {
        return null;
    });
})
    ->withExceptions(function (Exceptions $exceptions): void {
    // Always answer with JSON for API URLs
    $exceptions->shouldRenderJsonWhen(
        fn (Request $request) => $request->is('api/*'),
    );
})
->booting(function () {
    // Use our custom handler for every exception
    app()->singleton(
        \Illuminate\Contracts\Debug\ExceptionHandler::class,
        \App\Exceptions\Handler::class
    );
})
->create();