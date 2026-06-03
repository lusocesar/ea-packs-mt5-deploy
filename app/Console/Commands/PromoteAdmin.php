<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class PromoteAdmin extends Command
{
    protected $signature = 'admin:promote {email : Email do utilizador}';
    protected $description = 'Promove um utilizador a administrador';

    public function handle(): int
    {
        $email = $this->argument('email');
        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("Utilizador com email {$email} não encontrado.");
            return self::FAILURE;
        }

        $user->update(['is_admin' => true]);
        $this->info("{$user->name} ({$email}) promovido a administrador com sucesso.");

        return self::SUCCESS;
    }
}
