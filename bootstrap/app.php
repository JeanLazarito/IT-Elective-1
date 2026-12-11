<?php

use App\Http\Middleware\CheckRole;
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
        // Short name used in routes: ->middleware('role:admin,staff')
        $middleware->alias(['role' => CheckRole::class]);
        // Guests who hit a protected page are sent to /login
        $middleware->redirectGuestsTo('/login');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Database unreachable (MySQL stopped, wrong .env settings, missing database): show a friendly page
        $exceptions->render(function (Throwable $e) {
            $pdo = $e instanceof PDOException ? $e : $e->getPrevious();
            $connectionErrors = [2002, 2006, 1045, 1049]; // refused/gone away, bad login, unknown database
            if ($pdo instanceof PDOException && in_array((int) ($pdo->errorInfo[1] ?? $pdo->getCode()), $connectionErrors, true)) {
                return response()->view('errors.database', [], 503);
            }
        });
    })->create();
