<?php

/**
 * routes/admin.php — dashboard API (served under /api/admin).
 * Loaded with the `web` middleware group (session cookie + CSRF protection), see bootstrap/app.php.
 * Access levels: any signed-in role can read; owner + editor can change content; only the owner manages accounts.
 */

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// ───────── Sign in (guests; 5 attempts per minute) ─────────
Route::get('/auth/csrf', [AuthController::class, 'csrf']);
Route::post('/auth/login', [AuthController::class, 'login'])->middleware('throttle:login');
// ───────── End of Sign in ─────────

Route::middleware(['auth', 'throttle:admin'])->group(function () {

    // ───────── Any signed-in role (owner / editor / viewer) ─────────
    Route::middleware('role:owner,editor,viewer')->group(function () {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/auth/change-password', [AuthController::class, 'changePassword']);

        Route::get('/site', [SiteController::class, 'show']);
        Route::get('/projects', [ProjectController::class, 'index']);
        Route::get('/messages', [MessageController::class, 'index']);
        Route::get('/media', [MediaController::class, 'index']);
        Route::get('/analytics', [AnalyticsController::class, 'index']);
    });
    // ───────── End of Any signed-in role ─────────

    // ───────── Content changes (owner + editor) ─────────
    Route::middleware('role:owner,editor')->group(function () {
        Route::put('/site', [SiteController::class, 'update']);

        Route::put('/projects/order', [ProjectController::class, 'reorder']); // before /projects/{project}
        Route::post('/projects', [ProjectController::class, 'store']);
        Route::put('/projects/{project}', [ProjectController::class, 'update']);
        Route::delete('/projects/{project}', [ProjectController::class, 'destroy']);

        Route::patch('/messages/{message}', [MessageController::class, 'update']);
        Route::delete('/messages/{message}', [MessageController::class, 'destroy']);

        Route::post('/media', [MediaController::class, 'store']);
        Route::delete('/media/{media}', [MediaController::class, 'destroy']);
    });
    // ───────── End of Content changes ─────────

    // ───────── Owner only ─────────
    Route::middleware('role:owner')->group(function () {
        Route::post('/site/reset', [SiteController::class, 'reset']);

        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
    });
    // ───────── End of Owner only ─────────
});
