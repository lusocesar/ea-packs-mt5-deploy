<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class DeploySocial extends Command
{
    protected $signature = 'deploy:social
                            {--no-composer : Skip composer install}
                            {--no-migrate : Skip migrations}
                            {--no-cache : Skip cache generation}';

    protected $description = 'Deploy social login updates (composer, migrate, cache)';

    public function handle(): int
    {
        $this->info('Starting social login deploy...');
        $this->newLine();

        $steps = [];

        if (! $this->option('no-composer')) {
            $steps[] = ['composer install --no-dev --optimize-autoloader', 'Installing dependencies'];
        }

        if (! $this->option('no-migrate')) {
            $steps[] = ['php artisan migrate --force', 'Running migrations'];
        }

        if (! $this->option('no-cache')) {
            $steps[] = ['php artisan config:cache', 'Caching config'];
            $steps[] = ['php artisan route:cache', 'Caching routes'];
            $steps[] = ['php artisan view:cache', 'Caching views'];
        }

        $total = count($steps);
        $current = 0;

        foreach ($steps as [$command, $label]) {
            $current++;
            $this->info("[{$current}/{$total}] {$label}...");

            $process = Process::fromShellCommandline($command);
            $process->setTimeout(300);
            $process->run(function ($type, $buffer) {
                if ($this->output->isVerbose()) {
                    $this->output->write($buffer);
                }
            });

            if (! $process->isSuccessful()) {
                $this->error("Failed: {$label}");
                $this->error($process->getErrorOutput());
                return self::FAILURE;
            }

            $this->line("  <fg=green>✓ Done</>");
        }

        $this->newLine();
        $this->info('Deploy completed successfully!');
        $this->line('Run <fg=yellow>php artisan social:status</> to verify configuration.');

        return self::SUCCESS;
    }
}
