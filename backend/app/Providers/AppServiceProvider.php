<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

/**
 * Application service provider (registered in bootstrap/providers.php): defines the rate limits.
 */
class AppServiceProvider extends ServiceProvider
{
    // ───────── Rate limits ─────────
    public function boot(): void
    {
        // Login: 5 tries per minute for each IP + username pair (slows password guessing)
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)
            ->by($request->ip() . '|' . strtolower((string) $request->input('username')))
            ->response(fn () => response()->json(['message' => 'محاولات كثيرة. انتظر دقيقة ثم حاول من جديد.'], 429)));

        // Contact form: 5 messages per 10 minutes per IP (stops spam)
        RateLimiter::for('contact', fn (Request $request) => Limit::perMinutes(10, 5)->by($request->ip())
            ->response(fn () => response()->json(['message' => 'أرسلت رسائل كثيرة، حاول لاحقاً.'], 429)));

        // Page-view pings: 120 per minute per IP
        RateLimiter::for('track', fn (Request $request) => Limit::perMinute(120)->by($request->ip()));

        // Dashboard API: 300 requests per minute per account
        RateLimiter::for('admin', fn (Request $request) => Limit::perMinute(300)->by($request->user()?->id ?: $request->ip()));
    }
    // ───────── End of Rate limits ─────────
}
