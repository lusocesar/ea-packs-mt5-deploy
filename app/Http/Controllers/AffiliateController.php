<?php

namespace App\Http\Controllers;

use App\Models\Affiliate;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AffiliateController extends Controller
{
    /**
     * Show affiliate dashboard.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $affiliate = Affiliate::with('referrals.order')->where('user_id', $user->id)->first();

        if (!$affiliate) {
            return view('affiliate.join', ['user' => $user]);
        }

        $pendingEarnings = $affiliate->referrals()->where('status', 'pending')->sum('commission_cents');
        $paidEarnings = $affiliate->referrals()->where('status', 'paid')->sum('commission_cents');

        return view('affiliate.dashboard', compact('affiliate', 'pendingEarnings', 'paidEarnings'));
    }

    /**
     * Join affiliate program.
     */
    public function join(Request $request)
    {
        $user = $request->user();

        $existing = Affiliate::where('user_id', $user->id)->first();
        if ($existing) {
            return redirect()->route('affiliate.dashboard', ['locale' => app()->getLocale()])
                ->with('info', __('Já és afiliado.'));
        }

        $affiliate = Affiliate::create([
            'user_id' => $user->id,
            'code' => Affiliate::generateCode(),
            'commission_rate' => 20,
        ]);

        return redirect()->route('affiliate.dashboard', ['locale' => app()->getLocale()])
            ->with('success', __('Bem-vindo ao programa de afiliados! O teu código é: :code', ['code' => $affiliate->code]));
    }
}
