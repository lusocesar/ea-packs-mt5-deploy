<?php
require "vendor/autoload.php";
$app = require_once "bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$request = Illuminate\Http\Request::create('http://eapacksmt5.com/debug-headers', 'GET', [], [], [], $_SERVER);
$response = $kernel->handle($request);
echo $response->getContent();
