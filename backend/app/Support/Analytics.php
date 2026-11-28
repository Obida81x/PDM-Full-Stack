<?php

namespace App\Support;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Visit;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Builds the analytics report of the dashboard from the tracked page views.
 * Definitions: a "visit" is one visitor on one day; "visitors" are distinct visitors; "pageviews" are all rows.
 */
class Analytics
{
    private const COUNTRIES = [
        'PS' => 'فلسطين', 'SA' => 'السعودية', 'JO' => 'الأردن', 'AE' => 'الإمارات', 'EG' => 'مصر', 'KW' => 'الكويت',
        'QA' => 'قطر', 'LB' => 'لبنان', 'IQ' => 'العراق', 'OM' => 'عُمان', 'BH' => 'البحرين', 'US' => 'أمريكا',
    ];
    private const DEVICES = ['mobile' => 'جوال', 'desktop' => 'حاسوب', 'tablet' => 'تابلت'];

    /** Full report for the last `$days` days (shape expected by the dashboard). */
    public static function report(int $days): array
    {
        $from = Carbon::today()->subDays($days - 1);
        $rows = Visit::where('created_at', '>=', $from->copy()->subDays($days))->get();
        $current = $rows->where('created_at', '>=', $from);
        $previous = $rows->where('created_at', '<', $from);

        $sessions = self::sessions($current);
        $visitors = $current->pluck('visitor')->unique();
        $knownBefore = Visit::where('created_at', '<', $from)->whereIn('visitor', $visitors)->distinct()->pluck('visitor');

        $pages = self::topPages($current);

        return [
            'range' => $days,
            'totals' => [
                'visits' => $sessions->count(),
                'visitors' => $visitors->count(),
                'pageviews' => $current->count(),
                'avgDuration' => (int) round($sessions->where('views', '>', 1)->avg('seconds') ?? 0),
                'bounceRate' => self::percent($sessions->where('views', 1)->count(), $sessions->count()),
                'newVisitorsRate' => self::percent($visitors->count() - $knownBefore->count(), $visitors->count()),
                'online' => Visit::where('created_at', '>=', now()->subMinutes(5))->distinct()->count('visitor'),
                'deltas' => [
                    'visits' => self::delta($sessions->count(), self::sessions($previous)->count()),
                    'visitors' => self::delta($visitors->count(), $previous->pluck('visitor')->unique()->count()),
                    'pageviews' => self::delta($current->count(), $previous->count()),
                ],
            ],
            'daily' => self::daily($current, $from, $days),
            'topPages' => $pages,
            'projectViews' => $pages->filter(fn ($p) => str_starts_with($p['path'], '/projects/'))
                ->map(fn ($p) => ['title' => $p['title'], 'views' => $p['views']])->values(),
            'sources' => self::split($sessions, fn ($s) => self::source($s['referrer'])),
            'devices' => self::split($sessions, fn ($s) => self::DEVICES[$s['device']] ?? $s['device']),
            'browsers' => self::split($sessions, fn ($s) => $s['browser']),
            'countries' => self::split($sessions, fn ($s) => $s['country'] ? (self::COUNTRIES[$s['country']] ?? 'دول أخرى') : 'غير معروف'),
            'languages' => self::split($sessions, fn ($s) => $s['lang'] === 'en' ? 'English' : 'العربية'),
            'hours' => self::hours($current),
            'form' => self::form($from, $visitors->count()),
        ];
    }

    // ───────── Helpers ─────────
    /** Contact-form messages in the range and the share of visitors who wrote one (one decimal). */
    private static function form(Carbon $from, int $visitors): array
    {
        $messages = ContactMessage::where('created_at', '>=', $from)->count();

        return ['messages' => $messages, 'conversion' => $visitors > 0 ? round($messages / $visitors * 100, 1) : 0];
    }

    /** Groups page views into visits (visitor + day) with views count, duration and the first row's attributes. */
    private static function sessions(Collection $rows): Collection
    {
        return $rows->sortBy('created_at')->groupBy(fn ($v) => $v->visitor . '|' . $v->created_at->toDateString())
            ->map(fn ($g) => [
                'views' => $g->count(),
                'seconds' => (int) abs($g->last()->created_at->diffInSeconds($g->first()->created_at)),
                'referrer' => $g->first()->referrer,
                'device' => $g->first()->device,
                'browser' => $g->first()->browser,
                'country' => $g->first()->country,
                'lang' => $g->first()->lang,
            ])->values();
    }

    /** One entry per day of the range (days without traffic are 0). */
    private static function daily(Collection $rows, Carbon $from, int $days): array
    {
        $byDay = $rows->groupBy(fn ($v) => $v->created_at->toDateString());

        return collect(range(0, $days - 1))->map(function ($i) use ($from, $byDay) {
            $date = $from->copy()->addDays($i)->toDateString();
            $day = $byDay->get($date, collect());

            return [
                'date' => $date,
                'visits' => $day->pluck('visitor')->unique()->count(),
                'visitors' => $day->pluck('visitor')->unique()->count(),
                'pageviews' => $day->count(),
            ];
        })->all();
    }

    /** Most viewed pages with a readable title. */
    private static function topPages(Collection $rows): Collection
    {
        $titles = Project::all()->mapWithKeys(fn ($p) => ['/projects/' . $p->slug => $p->data['title'] ?? $p->slug]);

        return $rows->groupBy('path')->map(fn ($g, $path) => [
            'path' => $path,
            'title' => match (true) {
                $path === '/' => 'الرئيسية',
                $path === '/story' => 'قصتنا',
                default => $titles[$path] ?? $path,
            },
            'views' => $g->count(),
        ])->sortByDesc('views')->take(8)->values();
    }

    /** Page views per hour of the day (0–23). */
    private static function hours(Collection $rows): array
    {
        $byHour = $rows->groupBy(fn ($v) => (int) $v->created_at->format('G'));

        return collect(range(0, 23))->map(fn ($h) => $byHour->get($h, collect())->count())->all();
    }

    /** Counts sessions per label, biggest first: [['name' => ..., 'value' => ...], ...] */
    private static function split(Collection $sessions, callable $label): array
    {
        return $sessions->countBy($label)->sortDesc()
            ->map(fn ($value, $name) => ['name' => $name, 'value' => $value])->values()->all();
    }

    /** Traffic source from the referrer host. */
    private static function source(?string $host): string
    {
        return match (true) {
            !$host => 'مباشر',
            (bool) preg_match('/google|bing|duckduckgo|yahoo/i', $host) => 'محركات البحث',
            (bool) preg_match('/instagram/i', $host) => 'انستجرام',
            (bool) preg_match('/linkedin/i', $host) => 'لينكدإن',
            default => 'مواقع أخرى',
        };
    }

    private static function percent(int|float $part, int|float $total): int
    {
        return $total > 0 ? (int) round($part / $total * 100) : 0;
    }

    private static function delta(int $now, int $before): int
    {
        return (int) round(($now - $before) / max($before, 1) * 100);
    }
    // ───────── End of Helpers ─────────
}
