<?php

namespace App\Console\Commands;

use App\Models\Blacklist;
use Illuminate\Console\Command;

class BlacklistAdd extends Command
{
    protected $signature = 'blacklist:add
                            {type : Tipo: account_number, broker_server, ip_address, email}
                            {value : Valor a banir}
                            {--reason= : Motivo do banimento}';

    protected $description = 'Adiciona um valor à blacklist global';

    public function handle(): int
    {
        $type = $this->argument('type');
        $value = $this->argument('value');
        $reason = $this->option('reason') ?? 'Banimento manual';

        $validTypes = ['account_number', 'broker_server', 'ip_address', 'email'];
        if (! in_array($type, $validTypes)) {
            $this->error("Tipo inválido. Use: " . implode(', ', $validTypes));
            return 1;
        }

        if (Blacklist::isBanned($type, $value)) {
            $this->warn("Já existe um ban para {$type} = {$value}");
            return 0;
        }

        Blacklist::create([
            'type' => $type,
            'value' => $value,
            'reason' => $reason,
            'banned_by' => null,
            'banned_at' => now(),
        ]);

        $this->info("✅ Banido: {$type} = {$value}");
        $this->line("  Motivo: {$reason}");

        return 0;
    }
}
