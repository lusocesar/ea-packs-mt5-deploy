<?php

use App\Jobs\DetectFraudJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Deteção automática de fraude — corre a cada hora
Schedule::job(new DetectFraudJob)->hourly();

// Relatório diário de estatísticas (8h da manhã)
Schedule::command('license:list')->dailyAt('08:00');

// Backup da base de dados (3h da manhã)
Schedule::command('backup:database')->dailyAt('03:00');
