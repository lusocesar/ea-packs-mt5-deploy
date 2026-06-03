<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProductPurchased
{
    public function handle(Request $request, Closure $next): Response
    {
        $productId = $request->route('product');

        $hasAccess = $request->user()->orders()
            ->where('product_id', $productId)
            ->where('status', 'paid')
            ->exists();

        if (! $hasAccess) {
            abort(403, __('Acesso negado. Precisas de comprar este produto primeiro.'));
        }

        return $next($request);
    }
}
