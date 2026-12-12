<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Throwable;

// Checks MySQL on every web request, so the "Can't reach the database" page shows
// even on pages that do not query the database (such as /login with file sessions).
class EnsureDatabaseAvailable
{
    // 2002 can't connect, 2006 server gone away, 1045 bad login, 1049 unknown database
    private const CONNECTION_ERRORS = [2002, 2006, 1045, 1049];

    public function handle(Request $request, Closure $next)
    {
        try {
            DB::connection()->getPdo();
        } catch (Throwable $e) {
            if (self::isConnectionError($e)) {
                return response()->view('errors.database', [], 503)->header('Cache-Control', 'no-store');
            }
            throw $e;
        }

        return $next($request);
    }

    public static function isConnectionError(Throwable $e): bool
    {
        for ($current = $e; $current !== null; $current = $current->getPrevious()) {
            $code = (int) ($current->errorInfo[1] ?? 0);
            if (in_array($code, self::CONNECTION_ERRORS, true)) {
                return true;
            }
            if (preg_match('/\[(2002|2006|1045|1049)\]/', $current->getMessage())) {
                return true;
            }
        }

        return false;
    }
}
