<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Adds the browser security headers to every response that goes through Laravel
 * (API, website and dashboard pages). The Content-Security-Policy only allows what the apps really use.
 */
class SecurityHeaders
{
    /** Default CSP: own scripts only, Google Fonts for styles/fonts, https images (project covers). */
    public const CSP = "default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; "
        . "font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:; connect-src 'self'; "
        . "object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'";

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $headers = $response->headers;

        $headers->set('X-Content-Type-Options', 'nosniff');           // no MIME sniffing
        $headers->set('X-Frame-Options', 'DENY');                     // cannot be framed (clickjacking)
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');
        $headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        if ($request->isSecure()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // HTML pages get a CSP (a page may already have set its own, e.g. with analytics allowed)
        $isHtml = str_contains((string) $headers->get('Content-Type'), 'text/html');
        if ($isHtml && !$headers->has('Content-Security-Policy')) {
            $headers->set('Content-Security-Policy', self::CSP);
        }

        return $response;
    }
}
