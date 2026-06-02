<?php

namespace App\Console\Commands;

use App\Models\Blacklist;
use Illuminate\Console\Command;

class BlacklistRemove extends Command
{
    protected $signature = 'blacklist:remove
                            {type : Tipo: account_number, broker_server, ip_address, email}
                            {value : Valor a remover}';

    protected $description = 'Remove um valor da blacklist global';

    public function handle(): int
    {
        $type = $this->argument('type');
        $value = $this->argument('value');

        $entry = Blacklist::where('type', $type)
            ->where('value', $value)
            ->first();

        if (! $entry) {
            $this->warn("Nenhum ban encontrado para {$type} = {$value}");
            return 0;
        }

        $entry->delete();

        $this->info("✅ Removido: {$type} = {$value}");

        return 0;
    }
}
