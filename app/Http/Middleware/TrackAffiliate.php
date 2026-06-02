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

        if ($code) {
            $affiliate = Affiliate::active()->where('code', $code)->first();
            if ($affiliate) {
                // Store in cookie for 30 days
                cookie()->queue('affiliate_code', $code, 60 * 24 * 30);
            }
        }

        return $next($request);
    }
}
