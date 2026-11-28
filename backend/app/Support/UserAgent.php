<?php

namespace App\Support;

/**
 * Tiny user-agent helpers for analytics (no external library, only coarse categories are kept).
 */
class UserAgent
{
    /** Crawlers and tools are not counted as visitors. */
    public static function isBot(string $ua): bool
    {
        return $ua === '' || preg_match('/bot|crawl|spider|slurp|preview|headless|curl|wget|python|monitor|facebookexternalhit/i', $ua) === 1;
    }

    /** mobile | tablet | desktop */
    public static function device(string $ua): string
    {
        if (preg_match('/ipad|tablet|android(?!.*mobile)/i', $ua)) {
            return 'tablet';
        }

        return preg_match('/mobi|iphone|android/i', $ua) ? 'mobile' : 'desktop';
    }

    /** Browser family; the order matters because most browsers also contain "Chrome" or "Safari". */
    public static function browser(string $ua): string
    {
        return match (true) {
            (bool) preg_match('/edg\//i', $ua) => 'Edge',
            (bool) preg_match('/opr\/|opera/i', $ua) => 'Opera',
            (bool) preg_match('/firefox|fxios/i', $ua) => 'Firefox',
            (bool) preg_match('/chrome|crios/i', $ua) => 'Chrome',
            (bool) preg_match('/safari/i', $ua) => 'Safari',
            default => 'Other',
        };
    }
}
