<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SecurityHeaders;
use App\Support\SiteContent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Serves the two built single-page apps from public/site and public/admin.
 * Every non-file URL lands here, so refreshing /story or /admin/projects works.
 */
class SpaController extends Controller
{
    // ───────── Website ─────────
    /** The website page, with the title / description / social-card tags filled from the saved settings. */
    public function site(): Response
    {
        $settings = SiteContent::get()['settings'];
        $lang = $settings['defaultLang'] ?? 'ar';
        $title = $settings['seo']['title'][$lang] ?? ($settings['siteName'][$lang] ?? 'PDM');
        $description = $settings['seo']['description'][$lang] ?? '';

        $tags = [
            '<meta name="description" content="' . e($description) . '">',
            '<meta property="og:type" content="website">',
            '<meta property="og:title" content="' . e($title) . '">',
            '<meta property="og:description" content="' . e($description) . '">',
        ];
        if (!empty($settings['seo']['ogImage'])) {
            $tags[] = '<meta property="og:image" content="' . e(url($settings['seo']['ogImage'])) . '">';
        }

        $html = $this->page('site');
        $html = preg_replace('#<title>.*?</title>#s', '<title>' . e($title) . '</title>', $html, 1);
        $html = str_replace('</head>', implode("\n    ", $tags) . "\n  </head>", $html);

        $response = $this->html($html);

        // maintenance mode: search engines get 503, the app itself shows the maintenance message
        if (!empty($settings['maintenance']['on'])) {
            $response->setStatusCode(503)->header('Retry-After', '3600');
        }

        // Google Analytics (only when an id is saved) needs its own hosts in the CSP
        if (!empty($settings['tracking']['googleAnalyticsId'])) {
            $response->header('Content-Security-Policy', str_replace(
                ["script-src 'self'", "connect-src 'self'"],
                ["script-src 'self' https://www.googletagmanager.com", "connect-src 'self' https://*.google-analytics.com https://*.googletagmanager.com"],
                SecurityHeaders::CSP
            ));
        }

        return $response;
    }
    // ───────── End of Website ─────────

    // ───────── Fallback ─────────
    /** Any other GET address: unknown API paths answer JSON 404, everything else is a website page (React Router decides). */
    public function fallback(Request $request): Response|JsonResponse
    {
        return $request->is('api/*') ? response()->json(['message' => 'غير موجود.'], 404) : $this->site();
    }
    // ───────── End of Fallback ─────────

    // ───────── Dashboard ─────────
    public function admin(): Response
    {
        return $this->html($this->page('admin'))->header('X-Robots-Tag', 'noindex, nofollow');
    }
    // ───────── End of Dashboard ─────────

    // ───────── Helpers ─────────
    /** Reads a built index.html (or explains that the front-end was not built yet). */
    private function page(string $app): string
    {
        $file = public_path("$app/index.html");
        abort_unless(is_file($file), 503, 'The front-end is not built yet. Run "npm run build" in the project root.');

        return file_get_contents($file);
    }

    private function html(string $html): Response
    {
        return response($html)->header('Content-Type', 'text/html; charset=UTF-8');
    }
    // ───────── End of Helpers ─────────
}
