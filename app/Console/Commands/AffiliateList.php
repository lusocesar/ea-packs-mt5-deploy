<?php

namespace App\Console\Commands;

use App\Models\Affiliate;
use Illuminate\Console\Command;

class AffiliateList extends Command
{
    protected $signature = 'affiliate:list';
    protected $description = 'List all affiliates';

    public function handle(): void
    {
        $affiliates = Affiliate::with('user')->get();

        if ($affiliates->isEmpty()) {
            $this->warn('No affiliates found.');
            return;
        }

        $rows = $affiliates->map(fn ($a) => [
            $a->user->email,
            $a->code,
            $a->commission_rate . '%',
            $a->total_referrals,
            '€' . number_format($a->total_earnings_cents / 100, 2),
            '€' . number_format($a->balance_cents / 100, 2),
            $a->is_active ? 'Active' : 'Inactive',
        ]);

        $this->table(['Email', 'Code', 'Rate', 'Referrals', 'Total', 'Balance', 'Status'], $rows);
    }
}
