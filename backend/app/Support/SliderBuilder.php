<?php

namespace App\Support;

use App\Models\Project;

/**
 * Builds the final hero-slider list the website shows.
 *  - custom mode (and at least one active slide): the slides the admin uploaded;
 *  - otherwise: the cover + gallery images of every published project that is marked "inSlider".
 */
class SliderBuilder
{
    /** Slider settings (autoplay, interval, transition…) plus the final `slides` list. */
    public static function build(): array
    {
        $config = SiteContent::get()['slider'];

        $custom = collect($config['slides'] ?? [])
            ->filter(fn ($s) => !empty($s['active']) && self::isImage($s['image'] ?? ''))
            ->map(fn ($s) => [
                'image' => $s['image'],
                'alt' => $s['alt'] ?? '',
                'title' => $s['title'] ?? null,
                'subtitle' => $s['subtitle'] ?? null,
            ]);

        $slides = (!empty($config['customEnabled']) && $custom->isNotEmpty())
            ? $custom->values()->all()
            : self::fromProjects();

        unset($config['customEnabled']);
        $config['slides'] = $slides;

        return $config;
    }

    /** Automatic mode: project images in project order, without duplicates. */
    private static function fromProjects(): array
    {
        $slides = [];
        $seen = [];

        foreach (Project::where('published', true)->orderBy('order')->get() as $project) {
            $doc = $project->toPanel();
            if (($doc['inSlider'] ?? true) === false) {
                continue;
            }
            // gallery items can also be built-in illustration names; only real image addresses are used
            foreach (array_merge([$doc['cover'] ?? ''], $doc['gallery'] ?? []) as $image) {
                if (self::isImage($image) && !isset($seen[$image])) {
                    $seen[$image] = true;
                    $slides[] = ['image' => $image, 'alt' => $doc['title'] ?? '', 'projectSlug' => $doc['slug']];
                }
            }
        }

        return $slides;
    }

    /** True for an image address (relative path or http(s) URL), false for empty values and illustration names. */
    private static function isImage(mixed $value): bool
    {
        return is_string($value) && preg_match('#^(/|https?://)#i', $value) === 1;
    }
}
