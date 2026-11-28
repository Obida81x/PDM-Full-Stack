<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrackRequest;
use App\Models\Visit;
use App\Support\SiteContent;
use App\Support\UserAgent;

/**
 * Receives the website's page-view ping. Stores no IP address or raw user agent:
 * the visitor is an irreversible HMAC, the referrer is reduced to its host.
 */
class TrackController extends Controller
{
    // ───────── Handle ─────────
    public function __invoke(TrackRequest $request)
    {
        $ua = (string) $request->userAgent();
        $enabled = SiteContent::get()['settings']['tracking']['enabled'] ?? false;

        if ($enabled && !UserAgent::isBot($ua)) {
            $referrerHost = parse_url((string) $request->input('referrer'), PHP_URL_HOST) ?: null;
            $country = strtoupper((string) $request->header('CF-IPCountry')); // sent by Cloudflare when used

            Visit::create([
                'visitor' => hash_hmac('sha1', $request->ip() . '|' . $ua, (string) config('app.key')),
                'path' => $request->input('path'),
                'lang' => $request->input('lang'),
                'referrer' => $referrerHost === $request->getHost() ? null : $referrerHost,
                'device' => UserAgent::device($ua),
                'browser' => UserAgent::browser($ua),
                'country' => preg_match('/^[A-Z]{2}$/', $country) ? $country : null,
            ]);
        }

        return response()->noContent();
    }
    // ───────── End of Handle ─────────
}
