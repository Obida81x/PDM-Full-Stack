<?php

namespace App\Support;

use App\Models\Project;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

/**
 * Access to the editable site document (texts, numbers, contact, slider, settings, story)
 * and to the factory defaults (database/data/defaults.json) used by the seeder and the "reset" button.
 */
class SiteContent
{
    private const KEY = 'site';

    // ───────── Defaults ─────────
    /** The factory content: ['site' => [...], 'projects' => [...]] */
    public static function defaults(): array
    {
        return json_decode(file_get_contents(database_path('data/defaults.json')), true, 512, JSON_THROW_ON_ERROR);
    }
    // ───────── End of Defaults ─────────

    // ───────── Read / write ─────────
    /** The saved site document (falls back to the defaults before anything was saved). */
    public static function get(): array
    {
        $row = Setting::find(self::KEY);

        return $row ? json_decode($row->value, true, 512, JSON_THROW_ON_ERROR) : self::defaults()['site'];
    }

    /** Replaces the whole site document. */
    public static function save(array $site): void
    {
        Setting::updateOrCreate(
            ['key' => self::KEY],
            ['value' => json_encode($site, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)]
        );
    }
    // ───────── End of Read / write ─────────

    // ───────── Reset ─────────
    /** Restores the site document AND the projects to the factory defaults (all current projects are replaced). */
    public static function resetToDefaults(): void
    {
        $defaults = self::defaults();

        DB::transaction(function () use ($defaults) {
            self::save($defaults['site']);

            Project::query()->delete();
            foreach ($defaults['projects'] as $position => $project) {
                $model = (new Project())->fillFromPanel($project);
                $model->order = $position;
                $model->save();
            }
        });
    }
    // ───────── End of Reset ─────────
}
