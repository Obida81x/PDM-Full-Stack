<?php

namespace App\Http\Controllers;

use App\Models\Project;

/**
 * Public portfolio endpoints: only published projects are visible.
 */
class ProjectController extends Controller
{
    // ───────── Index ─────────
    /** All published projects in their saved order. */
    public function index()
    {
        return response()->json(
            Project::where('published', true)->orderBy('order')->get()->map->toPanel()->values()
        );
    }
    // ───────── End of Index ─────────

    // ───────── Show ─────────
    /** One published project by slug; unknown or draft slugs answer 404. */
    public function show(string $slug)
    {
        $project = Project::where('published', true)->where('slug', $slug)->first();

        return $project
            ? response()->json($project->toPanel())
            : response()->json(['message' => 'المشروع غير متوفر'], 404);
    }
    // ───────── End of Show ─────────
}
