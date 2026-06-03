<?php
// Test full Laravel request to landing page
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/pt', 'GET');
$start = microtime(true);
$response = $kernel->handle($request);
$elapsed = round((microtime(true) - $start) * 1000, 2);
echo 'Response: ' . $response->getStatusCode() . ' | Time: ' . $elapsed . 'ms';
