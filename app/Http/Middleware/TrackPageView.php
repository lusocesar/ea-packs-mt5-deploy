<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Skip tracking for bots, DNT, and non-GET requests
        if ($request->method() !== 'GET' || $this->isBot($request)) {
            return $response;
        }

        // Skip admin, API, and health routes
        if ($request->is('admin/*', 'api/*', 'health', 'stripe/*', 'storage/*')) {
            return $response;
        }

        PageView::create([
            'path' => $request->path(),
            'referrer' => $request->header('referer'),
            'utm_source' => $request->query('utm_source'),
            'utm_medium' => $request->query('utm_medium'),
            'utm_campaign' => $request->query('utm_campaign'),
            'user_agent' => $request->userAgent(),
            'ip_address' => $request->ip(),
            'user_id' => $request->user()?->id,
            'created_at' => now(),
        ]);

        return $response;
    }

    private function isBot(Request $request): bool
    {
        $ua = strtolower($request->userAgent() ?? '');
        $bots = ['bot', 'crawl', 'spider', 'slurp', 'facebookexternal', 'whatsapp'];
        foreach ($bots as $bot) {
            if (str_contains($ua, $bot)) {
                return true;
            }
        }
        return false;
    }
}
