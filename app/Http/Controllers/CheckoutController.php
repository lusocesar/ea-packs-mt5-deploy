<?php

namespace App\Http\Controllers;

use App\Models\Affiliate;
use App\Models\AffiliateReferral;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class CheckoutController extends Controller
{
    private const LOCALE_CURRENCY_MAP = [
        'pt' => 'eur',
        'pt-BR' => 'brl',
        'en' => 'usd',
        'es' => 'eur',
        'ja' => 'jpy',
        'zh' => 'cny',
        'zh-HK' => 'hkd',
        'ar' => 'usd',
        'ru' => 'rub',
        'tr' => 'try',
    ];

    private const CURRENCY_RATES = [
        'eur' => 1.0,
        'usd' => 1.08,
        'brl' => 6.15,
        'gbp' => 0.84,
        'jpy' => 165.0,
        'cny' => 7.85,
        'hkd' => 8.45,
        'rub' => 95.0,
        'try' => 36.5,
    ];

    public function __construct()
    {
        $key = config('services.stripe.secret');
        if ($key && !str_contains($key, 'placeholder') && !str_contains($key, 'sk_test_***') && strlen($key) > 20) {
            Stripe::setApiKey($key);
        }
    }

    public function checkout(Request $request, string $locale, string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();

        // If user is not logged in, redirect to login with intended URL
        if (!Auth::check()) {
            session()->put('url.intended', route('checkout', ['locale' => $locale, 'slug' => $slug]));
            return redirect()->route('login');
        }

        return view('checkout.confirm', compact('product', 'locale'));
    }

    public function process(Request $request, string $locale, string $slug)
    {
        $key = config('services.stripe.secret');
        if (!$key || str_contains($key, 'placeholder') || str_contains($key, 'sk_test_***') || strlen($key) <= 20) {
            Log::warning('Checkout bloqueado: Stripe key inválida ou não configurada', ['user_id' => Auth::id(), 'product_slug' => $slug]);
            return redirect()->route('products', ['locale' => $locale])
                ->with('warning', __('O sistema de pagamento está temporariamente indisponível. Contacta o suporte para alternativas.'));
        }

        $request->validate([
            'terms_accepted' => ['required', 'accepted'],
            'risk_acknowledged' => ['required', 'accepted'],
        ]);

        $product = Product::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $user = Auth::user();

        // Determine currency based on locale
        $currency = self::LOCALE_CURRENCY_MAP[$locale] ?? 'eur';
        $rate = self::CURRENCY_RATES[$currency] ?? 1.0;
        $unitAmount = (int) round($product->price_cents * $rate);
        
        // Minimum amounts per currency (Stripe limits)
        $minAmounts = ['jpy' => 50, 'rub' => 100, 'try' => 100];
        if (isset($minAmounts[$currency]) && $unitAmount < $minAmounts[$currency]) {
            $unitAmount = $minAmounts[$currency];
        }

        // Ensure Stripe customer exists
        if (!$user->stripe_id) {
            $user->createAsStripeCustomer();
        }

        // Payment methods based on currency/region
        $paymentMethods = ['card'];
        if (in_array($currency, ['eur', 'gbp'])) {
            $paymentMethods[] = 'sepa_debit';
        }
        if ($currency === 'brl') {
            $paymentMethods[] = 'boleto';
        }

        $session = Session::create([
            'customer' => $user->stripe_id,
            'payment_method_types' => $paymentMethods,
            'line_items' => [[
                'price_data' => [
                    'currency' => $currency,
                    'product_data' => [
                        'name' => $product->localized_name,
                        'description' => $product->localized_description,
                    ],
                    'unit_amount' => $unitAmount,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'locale' => $locale,
            'success_url' => route('checkout.success', ['locale' => $locale]) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout.cancel', ['locale' => $locale]) . '?session_id={CHECKOUT_SESSION_ID}',
            'metadata' => [
                'product_id' => $product->id,
                'product_slug' => $product->slug,
                'user_id' => $user->id,
                'currency' => $currency,
                'original_price_cents' => $product->price_cents,
            ],
        ]);

        // Check for affiliate cookie
        $affiliateCode = $request->cookie('affiliate_code');
        $affiliate = null;
        $commissionCents = null;

        if ($affiliateCode) {
            $affiliate = Affiliate::active()->where('code', $affiliateCode)->first();
            if ($affiliate && $affiliate->user_id !== $user->id) {
                $commissionCents = $affiliate->calculateCommission($product->price_cents);
            }
        }

        $order = Order::create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'status' => 'pending',
            'stripe_session_id' => $session->id,
            'affiliate_id' => $affiliate?->id,
            'affiliate_code_used' => $affiliateCode,
            'affiliate_commission_cents' => $commissionCents,
        ]);

        Log::info('Checkout iniciado', [
            'order_id' => $order->id,
            'user_id' => $user->id,
            'product_id' => $product->id,
            'stripe_session' => $session->id,
            'currency' => $currency,
            'unit_amount' => $unitAmount,
            'affiliate_id' => $affiliate?->id,
        ]);

        return redirect($session->url);
    }

    public function success(Request $request, string $locale)
    {
        $sessionId = $request->get('session_id');
        $session = null;

        if ($sessionId) {
            try {
                $session = Session::retrieve($sessionId);
            } catch (\Exception $e) {
                // silently fail, still show success page
            }
        }

        if ($session && $session->payment_status === 'paid') {
            $order = Order::with(['user', 'product'])
                ->where('stripe_session_id', $sessionId)
                ->first();

            if ($order && $order->status !== 'paid') {
                DB::transaction(function () use ($order) {
                    $order->update(['status' => 'paid', 'paid_at' => now()]);

                    // Create affiliate referral if applicable
                    if ($order->affiliate_id && $order->affiliate_commission_cents) {
                        AffiliateReferral::create([
                            'affiliate_id' => $order->affiliate_id,
                            'order_id' => $order->id,
                            'referred_user_id' => $order->user_id,
                            'commission_cents' => $order->affiliate_commission_cents,
                            'status' => 'pending',
                        ]);

                        // Update affiliate earnings
                        $affiliate = Affiliate::find($order->affiliate_id);
                        if ($affiliate) {
                            $affiliate->addEarnings($order->affiliate_commission_cents);
                        }
                    }

                    event(new \App\Events\OrderPaid($order));
                });
            }
        }

        return view('checkout.success', compact('session', 'locale'));
    }

    public function cancel(Request $request, string $locale)
    {
        $sessionId = $request->get('session_id');

        if ($sessionId) {
            $order = Order::where('stripe_session_id', $sessionId)->first();
            if ($order) {
                $order->update(['status' => 'cancelled']);
            }
        }

        return view('checkout.cancel', compact('locale'));
    }

    /**
     * Handle Stripe webhook events.
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $secret);
        } catch (\Exception $e) {
            return response('Invalid signature', 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            Log::info('Stripe webhook: checkout.session.completed', ['session_id' => $session->id]);
            try {
                $this->fulfillOrder($session->id);
            } catch (\Exception $e) {
                Log::error('Stripe webhook: falha no fulfillOrder', [
                    'session_id' => $session->id,
                    'error' => $e->getMessage(),
                ]);
                // Return 200 to prevent Stripe retries
                return response('Webhook received but fulfillment failed', 200);
            }
        }

        return response('Webhook handled', 200);
    }

    /**
     * Fulfill an order after payment confirmation.
     */
    private function fulfillOrder(string $sessionId): void
    {
        $order = Order::with(['user', 'product'])
            ->where('stripe_session_id', $sessionId)
            ->first();

        if (! $order) {
            Log::warning('FulfillOrder: order não encontrado', ['session_id' => $sessionId]);
            return;
        }

        if ($order->status === 'paid') {
            Log::info('FulfillOrder: order já pago', ['order_id' => $order->id]);
            return;
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'paid', 'paid_at' => now()]);

            if ($order->affiliate_id && $order->affiliate_commission_cents) {
                AffiliateReferral::create([
                    'affiliate_id' => $order->affiliate_id,
                    'order_id' => $order->id,
                    'referred_user_id' => $order->user_id,
                    'commission_cents' => $order->affiliate_commission_cents,
                    'status' => 'pending',
                ]);

                $affiliate = Affiliate::find($order->affiliate_id);
                if ($affiliate) {
                    $affiliate->addEarnings($order->affiliate_commission_cents);
                }
            }

            event(new \App\Events\OrderPaid($order));
        });
    }
}
