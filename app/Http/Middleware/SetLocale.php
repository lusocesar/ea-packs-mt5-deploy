<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    protected array $supported = ['pt', 'pt-BR', 'en', 'es', 'ar', 'ru', 'zh', 'zh-HK', 'ja', 'tr'];
    protected string $default = 'pt';

    public function handle(Request $request, Closure $next): Response
    {
        $segment = $request->segment(1);

        // 1. URL segment
        if (in_array($segment, $this->supported)) {
            App::setLocale($segment);
            Cookie::queue('locale', $segment, 60 * 24 * 365);
            return $next($request);
        }

        // 2. Cookie
        $cookie = $request->cookie('locale');
        if ($cookie && in_array($cookie, $this->supported)) {
            App::setLocale($cookie);
            return $next($request);
        }

        // 3. Accept-Language header
        $acceptLang = $request->getPreferredLanguage($this->supported);
        if ($acceptLang && in_array($acceptLang, $this->supported)) {
            App::setLocale($acceptLang);
            return $next($request);
        }

        // 4. Default
        App::setLocale($this->default);
        return $next($request);
    }
}
