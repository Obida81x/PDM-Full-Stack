<?php

/**
 * bootstrap/app.php — application bootstrap: routes, middleware and error handling.
 */

use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    // ───────── Routing ─────────
    ->withRouting(
        web: __DIR__.'/../routes/web.php',          // the two single-page apps
        api: __DIR__.'/../routes/api.php',          // public API for the website (/api)
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // dashboard API: /api/admin, with the web group so it gets the session cookie + CSRF protection
            Route::middleware('web')->prefix('api/admin')->group(base_path('routes/admin.php'));
        },
    )
    // ───────── End of Routing ─────────

    // ───────── Middleware ─────────
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);        // security headers on every response
        // Dashboard saves keep '' as '' (its inputs expect strings) and passwords are never trimmed
        $middleware->convertEmptyStringsToNull(except: [fn (Request $request) => $request->is('api/admin/*')]);
        $middleware->trimStrings(except: ['current', 'next']);
        $middleware->alias(['role' => EnsureRole::class]);  // role:owner,editor
    })
    // ───────── End of Middleware ─────────

    // ───────── Errors ─────────
    ->withExceptions(function (Exceptions $exceptions): void {
        // API callers always get JSON errors (never an HTML page or a redirect to a login form)
        $exceptions->shouldRenderJsonWhen(fn ($request) => $request->is('api/*') || $request->expectsJson());
    })
    // ───────── End of Errors ─────────
    ->create();
