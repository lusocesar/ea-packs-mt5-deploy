<?php

namespace App\Console\Commands;

use App\Models\Blacklist;
use Illuminate\Console\Command;

class BlacklistList extends Command
{
    protected $signature = 'blacklist:list {--type= : Filtrar por tipo}';

    protected $description = 'Lista todos os valores banidos';

    public function handle(): int
    {
        $query = Blacklist::query();

        if ($this->option('type')) {
            $query->where('type', $this->option('type'));
        }

        $entries = $query->orderBy('banned_at', 'desc')->get();

        if ($entries->isEmpty()) {
            $this->warn('Blacklist vazia.');
            return 0;
        }

        $rows = $entries->map(fn ($e) => [
            $e->type,
            $e->value,
            $e->reason ?? '—',
            $e->banned_at->format('d/m/Y H:i'),
        ]);

        $this->table(
            ['Tipo', 'Valor', 'Motivo', 'Banido em'],
            $rows
        );

        return 0;
    }
}
