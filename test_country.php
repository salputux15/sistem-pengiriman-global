<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

$response = Http::withoutVerifying()->get("https://restcountries.com/v3.1/all");
$data = $response->json();
var_dump(array_keys($data));
var_dump($data);
