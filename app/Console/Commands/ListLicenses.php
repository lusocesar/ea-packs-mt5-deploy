<?php

namespace App\Console\Commands;

use App\Models\License;
use Illuminate\Console\Command;

class ListLicenses extends Command
{
    protected $signature = 'license:list {--active : Apenas ativas} {--revoked : Apenas revogadas}';

    protected $description = 'Lista todas as licenças';

    public function handle(): int
    {
        $query = License::with(['user', 'product']);

        if ($this->option('active')) {
            $query->where('is_active', true);
        }

        if ($this->option('revoked')) {
            $query->where('is_active', false);
        }

        $licenses = $query->get();

        if ($licenses->isEmpty()) {
            $this->warn('Nenhuma licença encontrada.');
            return 0;
        }

        $rows = $licenses->map(fn ($l) => [
            $l->license_key,
            $l->user->email,
            $l->product->localized_name ?? $l->product->name,
            $l->is_active ? '✅ Ativa' : '❌ Revogada',
            implode(', ', $l->account_numbers ?? []),
            implode(', ', $l->broker_servers ?? []),
            $l->last_seen_at?->format('d/m/Y H:i') ?? '—',
        ]);

        $this->table(
            ['Key', 'Cliente', 'Produto', 'Estado', 'Conta(s)', 'Broker(s)', 'Último Ping'],
            $rows
        );

        return 0;
    }
}
