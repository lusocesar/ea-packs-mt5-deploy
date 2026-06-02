<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyApiKey
{
    /**
     * Verify the request contains a valid admin API key.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->header('X-Api-Key') ?: $request->input('api_key');

        if (! $apiKey || ! hash_equals((string) config('services.mtlicense.api_key'), (string) $apiKey)) {
            return response()->json([
                'status' => 'unauthorized',
                'message' => 'Invalid or missing API key',
            ], 401);
        }

        return $next($request);
    }
}
