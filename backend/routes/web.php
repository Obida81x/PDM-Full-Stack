<?php

/**
 * routes/web.php — the two single-page apps. Real files (JS, CSS, images, uploads) are served by the
 * web server before Laravel is reached, so only page addresses arrive here.
 */

use App\Http\Controllers\SpaController;
use Illuminate\Support\Facades\Route;

// ───────── Dashboard pages (/admin/…) ─────────
Route::get('/admin/{any?}', [SpaController::class, 'admin'])->where('any', '.*');
// ───────── End of Dashboard pages ─────────

// ───────── Website pages (everything else) ─────────
Route::fallback([SpaController::class, 'fallback']);
// ───────── End of Website pages ─────────
