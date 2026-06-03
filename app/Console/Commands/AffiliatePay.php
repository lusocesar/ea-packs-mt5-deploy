<?php

namespace App\Console\Commands;

use App\Models\Affiliate;
use Illuminate\Console\Command;

class AffiliatePay extends Command
{
    protected $signature = 'affiliate:pay {affiliate_id} {amount}';
    protected $description = 'Mark affiliate referrals as paid (amount in EUR)';

    public function handle(): void
    {
        $affiliate = Affiliate::find($this->argument('affiliate_id'));
        if (!$affiliate) {
            $this->error('Affiliate not found.');
            return;
        }

        $amountCents = (int) round((float) $this->argument('amount') * 100);

        if ($amountCents > $affiliate->balance_cents) {
            $this->error("Amount exceeds balance. Balance: €" . number_format($affiliate->balance_cents / 100, 2));
            return;
        }

        // Mark pending referrals as paid until amount is reached
        $pending = $affiliate->referrals()->where('status', 'pending')->orderBy('created_at')->get();
        $remaining = $amountCents;

        foreach ($pending as $referral) {
            if ($remaining <= 0) break;
            $referral->markAsPaid();
            $remaining -= $referral->commission_cents;
        }

        $affiliate->decrement('balance_cents', $amountCents);

        $this->info("Paid €" . number_format($amountCents / 100, 2) . " to affiliate {$affiliate->user->email}");
        $this->info("Remaining balance: €" . number_format($affiliate->balance_cents / 100, 2));
    }
}
