<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database';
    protected $description = 'Cria backup da base de dados SQLite';

    public function handle(): int
    {
        $dbPath = database_path('database.sqlite');
        if (! file_exists($dbPath)) {
            $this->error('Base de dados não encontrada.');
            return self::FAILURE;
        }

        $backupDir = storage_path('app/backups');
        if (! is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $filename = 'backup-' . now()->format('Y-m-d-His') . '.sqlite';
        $backupPath = $backupDir . '/' . $filename;

        if (! copy($dbPath, $backupPath)) {
            Log::error('Backup: falha ao copiar base de dados');
            $this->error('Falha ao criar backup.');
            return self::FAILURE;
        }

        // Keep only last 7 backups
        $backups = glob($backupDir . '/backup-*.sqlite');
        usort($backups, fn ($a, $b) => filemtime($b) <=> filemtime($a));
        foreach (array_slice($backups, 7) as $old) {
            unlink($old);
        }

        Log::info('Backup: base de dados copiada', ['file' => $filename, 'size' => filesize($backupPath)]);
        $this->info("Backup criado: {$filename}");

        return self::SUCCESS;
    }
}
