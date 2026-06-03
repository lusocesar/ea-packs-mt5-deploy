<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTermsAccepted
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            // Refresh from database to catch recent updates
            $user->refresh();
            
            if (is_null($user->terms_accepted_at)) {
                // Don't redirect if already on the terms acceptance page
                if (! $request->routeIs('terms.accept') && ! $request->routeIs('terms.accept.store')) {
                    return redirect()->route('terms.accept', ['locale' => app()->getLocale()]);
                }
            }
        }

        return $next($request);
    }
}
