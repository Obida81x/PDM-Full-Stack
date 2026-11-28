<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectRequest;
use App\Http\Requests\Admin\ReorderRequest;
use App\Models\Project;

/**
 * Dashboard: manage projects (drafts included).
 */
class ProjectController extends Controller
{
    // ───────── Index ─────────
    public function index()
    {
        return response()->json(Project::orderBy('order')->get()->map->toPanel()->values());
    }
    // ───────── End of Index ─────────

    // ───────── Store ─────────
    /** New projects go to the end of the list. */
    public function store(ProjectRequest $request)
    {
        $project = (new Project())->fillFromPanel($request->validated());
        $project->order = (Project::max('order') ?? -1) + 1;
        $project->save();

        return response()->json($project->toPanel(), 201);
    }
    // ───────── End of Store ─────────

    // ───────── Update ─────────
    public function update(ProjectRequest $request, Project $project)
    {
        $project->fillFromPanel($request->validated())->save();

        return response()->json($project->toPanel());
    }
    // ───────── End of Update ─────────

    // ───────── Destroy ─────────
    public function destroy(Project $project)
    {
        $project->delete();

        return response()->noContent();
    }
    // ───────── End of Destroy ─────────

    // ───────── Reorder ─────────
    /** Saves the new order: position in `ids` becomes the project's `order`. */
    public function reorder(ReorderRequest $request)
    {
        foreach ($request->validated('ids') as $position => $id) {
            Project::whereKey($id)->update(['order' => $position]);
        }

        return response()->json(['ok' => true]);
    }
    // ───────── End of Reorder ─────────
}
