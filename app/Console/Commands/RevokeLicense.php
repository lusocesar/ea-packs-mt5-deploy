<?php

namespace App\Console\Commands;

use App\Models\License;
use Illuminate\Console\Command;

class RevokeLicense extends Command
{
    protected $signature = 'license:revoke {license_key : License key a revogar}';

    protected $description = 'Revoga uma licença ativa';

    public function handle(): int
    {
        $licenseKey = $this->argument('license_key');

        $license = License::where('license_key', $licenseKey)->first();

        if (! $license) {
            $this->error("Licença não encontrada: {$licenseKey}");
            return 1;
        }

        if (! $license->is_active) {
            $this->warn("Licença já está revogada/inativa: {$licenseKey}");
            return 0;
        }

        $license->update(['is_active' => false]);

        $this->info("✅ Licença revogada com sucesso: {$licenseKey}");
        $this->line("  Cliente: {$license->user->name} ({$license->user->email})");
        $this->line("  Produto: {$license->product->localized_name}");
        $this->line("  Conta(s): " . implode(', ', $license->account_numbers ?? []));
        $this->line("  Broker(s): " . implode(', ', $license->broker_servers ?? []));

        return 0;
    }
}
