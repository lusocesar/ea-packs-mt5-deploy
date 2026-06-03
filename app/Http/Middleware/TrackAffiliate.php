<?php

namespace App\Http\Middleware;

use App\Models\Affiliate;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackAffiliate
{
    /**
     * Track affiliate referral via query parameter or cookie.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $code = $request->query('ref');

        // Validate format before querying DB (prevent DoS)
        if ($code && is_string($code) && preg_match('/^[a-zA-Z0-9_-]{1,20}$/', $code)) {
            $affiliate = Affiliate::active()->where('code', $code)->first();
            if ($affiliate) {
                // Store in cookie for 30 days
                cookie()->queue('affiliate_code', $code, 60 * 24 * 30);
            }
        }

        return $next($request);
    }
}
