<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

App\Models\Product::all()->each(function($p) {
    echo $p->slug . ": " . $p->name_pt . " | " . $p->price_eur . " | " . json_encode($p->bots) . " | active=" . $p->is_active . "\n";
});
