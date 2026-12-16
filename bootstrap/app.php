<?php

use App\Http\Middleware\CheckRole;
use App\Http\Middleware\EnsureDatabaseAvailable;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Railway terminates HTTPS at its proxy. Trust the forwarded scheme so
        // Laravel generates HTTPS URLs for assets and redirects.
        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR
                | Request::HEADER_X_FORWARDED_HOST
                | Request::HEADER_X_FORWARDED_PORT
                | Request::HEADER_X_FORWARDED_PROTO,
        );

        // Short name used in routes: ->middleware('role:admin,staff')
        $middleware->alias(['role' => CheckRole::class]);
        // Guests who hit a protected page are sent to /login
        $middleware->redirectGuestsTo('/login');
        // Check the database before any web page (including /login) is built
        $middleware->web(prepend: [EnsureDatabaseAvailable::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Database unreachable (MySQL stopped, wrong .env settings, missing database): show a friendly page.
        // Requests are also checked up front by EnsureDatabaseAvailable, so pages that never query the database still show it.
        $exceptions->render(function (Throwable $e) {
            if (EnsureDatabaseAvailable::isConnectionError($e)) {
                return response()->view('errors.database', [], 503)->header('Cache-Control', 'no-store');
            }
        });
    })->create();
