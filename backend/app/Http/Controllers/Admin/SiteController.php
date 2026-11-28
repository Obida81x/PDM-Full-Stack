<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiteRequest;
use App\Support\SiteContent;

/**
 * Dashboard: read, replace and reset the site document.
 */
class SiteController extends Controller
{
    // ───────── Show ─────────
    public function show()
    {
        return response()->json(SiteContent::get());
    }
    // ───────── End of Show ─────────

    // ───────── Update ─────────
    /** Replaces the document with the validated one (unknown keys are dropped by the request rules). */
    public function update(SiteRequest $request)
    {
        SiteContent::save($request->validated());

        return response()->json(SiteContent::get());
    }
    // ───────── End of Update ─────────

    // ───────── Reset ─────────
    /** Back to the factory content (site document and projects). Owner only. */
    public function reset()
    {
        SiteContent::resetToDefaults();

        return response()->json(['ok' => true]);
    }
    // ───────── End of Reset ─────────
}
