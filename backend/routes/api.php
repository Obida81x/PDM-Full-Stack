<?php

/**
 * routes/api.php — public API used by the website (served under /api, stateless, no login).
 * The dashboard API lives in routes/admin.php.
 */

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\TrackController;
use Illuminate\Support\Facades\Route;

// ───────── Content ─────────
Route::get('/site', [SiteController::class, 'show']);             // texts, numbers, contact, settings, story
Route::get('/slider', SliderController::class);                   // hero slider, ready to render
Route::get('/projects', [ProjectController::class, 'index']);     // published projects
Route::get('/projects/{slug}', [ProjectController::class, 'show']);
// ───────── End of Content ─────────

// ───────── Visitor actions (rate limited, see AppServiceProvider) ─────────
Route::post('/contact', [ContactMessageController::class, 'store'])->middleware('throttle:contact');
Route::post('/track', TrackController::class)->middleware('throttle:track');
// ───────── End of Visitor actions ─────────
