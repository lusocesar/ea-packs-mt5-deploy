<?php

namespace App\Console\Commands;

use App\Models\Affiliate;
use App\Models\User;
use Illuminate\Console\Command;

class AffiliateDeactivate extends Command
{
    protected $signature = 'affiliate:deactivate {user_id}';
    protected $description = 'Deactivate an affiliate';

    public function handle(): void
    {
        $user = User::find($this->argument('user_id'));
        if (!$user) {
            $this->error('User not found.');
            return;
        }

        $affiliate = Affiliate::where('user_id', $user->id)->first();
        if (!$affiliate) {
            $this->warn('User is not an affiliate.');
            return;
        }

        $affiliate->update(['is_active' => false]);
        $this->info("Affiliate {$user->email} deactivated.");
    }
}
