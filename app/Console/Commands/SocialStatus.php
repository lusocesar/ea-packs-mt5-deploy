<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SocialStatus extends Command
{
    protected $signature = 'social:status';

    protected $description = 'Check social login configuration status';

    public function handle(): int
    {
        $this->info('Social Login Configuration Status');
        $this->line(str_repeat('=', 50));

        $providers = [
            'auth0' => ['client_id', 'client_secret', 'base_url'],
            'google' => ['client_id', 'client_secret'],
            'facebook' => ['client_id', 'client_secret'],
            'apple' => ['client_id', 'client_secret'],
        ];

        $allReady = true;

        foreach ($providers as $provider => $keys) {
            $config = config("services.{$provider}");
            $ready = true;
            $missing = [];

            foreach ($keys as $key) {
                if (empty($config[$key] ?? null)) {
                    $ready = false;
                    $missing[] = $key;
                }
            }

            $status = $ready ? '<fg=green>✓ READY</>' : '<fg=red>✗ MISSING</>';
            $this->line("  {$provider}: {$status}");

            if (! $ready) {
                $allReady = false;
                foreach ($missing as $m) {
                    $this->line("    <fg=red>  → {$m} not set</>");
                }
            }
        }

        $this->newLine();

        // Check APP_URL
        $appUrl = config('app.url');
        $isHttps = str_starts_with($appUrl, 'https://');
        $this->line("APP_URL: {$appUrl}");
        $this->line("HTTPS: " . ($isHttps ? '<fg=green>✓ Yes</>' : '<fg=red>✗ No (Apple requires HTTPS)</>'));

        if (! $isHttps) {
            $allReady = false;
        }

        $this->newLine();

        if ($allReady) {
            $this->info('All providers are configured and ready!');
        } else {
            $this->warn('Some providers are not fully configured.');
            $this->line('Run with credentials set in .env to activate.');
        }

        return self::SUCCESS;
    }
}
