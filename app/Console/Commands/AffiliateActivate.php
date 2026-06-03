<?php

namespace App\Console\Commands;

use App\Models\Affiliate;
use App\Models\User;
use Illuminate\Console\Command;

class AffiliateActivate extends Command
{
    protected $signature = 'affiliate:activate {user_id} {--rate=20 : Commission rate percentage}';
    protected $description = 'Activate a user as an affiliate';

    public function handle(): void
    {
        $user = User::find($this->argument('user_id'));
        if (!$user) {
            $this->error('User not found.');
            return;
        }

        $existing = Affiliate::where('user_id', $user->id)->first();
        if ($existing) {
            $this->warn("User {$user->email} is already an affiliate with code: {$existing->code}");
            return;
        }

        $affiliate = Affiliate::create([
            'user_id' => $user->id,
            'code' => Affiliate::generateCode(),
            'commission_rate' => (int) $this->option('rate'),
        ]);

        $this->info("Affiliate activated!");
        $this->info("User: {$user->email}");
        $this->info("Code: {$affiliate->code}");
        $this->info("Rate: {$affiliate->commission_rate}%");
        $this->info("Link: " . route('home', ['locale' => 'pt']) . "?ref={$affiliate->code}");
    }
}
