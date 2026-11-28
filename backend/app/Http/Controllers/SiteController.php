<?php

namespace App\Http\Controllers;

use App\Support\SiteContent;

/**
 * Public: the site document the website renders (texts, numbers, contact, settings, story).
 */
class SiteController extends Controller
{
    // ───────── Show ─────────
    public function show()
    {
        return response()->json(SiteContent::get());
    }
    // ───────── End of Show ─────────
}
