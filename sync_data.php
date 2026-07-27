<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Country;
use App\Models\Port;
use Illuminate\Database\Eloquent\Model;

Model::unguard();

echo "Seeding Countries...\n";
$countries = [
    ['code' => 'US', 'name' => 'United States', 'population' => 331000000, 'region' => 'Americas', 'currency' => 'USD', 'language' => 'English'],
    ['code' => 'DE', 'name' => 'Germany', 'population' => 83000000, 'region' => 'Europe', 'currency' => 'EUR', 'language' => 'German'],
    ['code' => 'CN', 'name' => 'China', 'population' => 1400000000, 'region' => 'Asia', 'currency' => 'CNY', 'language' => 'Chinese'],
    ['code' => 'ID', 'name' => 'Indonesia', 'population' => 273000000, 'region' => 'Asia', 'currency' => 'IDR', 'language' => 'Indonesian'],
    ['code' => 'AU', 'name' => 'Australia', 'population' => 25000000, 'region' => 'Oceania', 'currency' => 'AUD', 'language' => 'English'],
];

foreach ($countries as $c) {
    Country::updateOrCreate(
        ['code' => $c['code']],
        [
            'name' => $c['name'],
            'population' => $c['population'],
            'region' => $c['region'],
            'currency' => $c['currency'],
            'language' => $c['language']
        ]
    );
}
echo "Countries Synced! Total: " . Country::count() . "\n";

echo "Seeding Major Ports...\n";
$ports = [
    ['name' => 'Port of Shanghai', 'country_code' => 'CN', 'latitude' => 31.2222, 'longitude' => 121.4581],
    ['name' => 'Port of Singapore', 'country_code' => 'SG', 'latitude' => 1.264, 'longitude' => 103.840],
    ['name' => 'Port of Rotterdam', 'country_code' => 'NL', 'latitude' => 51.8850, 'longitude' => 4.2867],
    ['name' => 'Port of Los Angeles', 'country_code' => 'US', 'latitude' => 33.7288, 'longitude' => -118.2620],
    ['name' => 'Port of Hamburg', 'country_code' => 'DE', 'latitude' => 53.5488, 'longitude' => 9.9872],
    ['name' => 'Port of Sydney', 'country_code' => 'AU', 'latitude' => -33.8568, 'longitude' => 151.2153],
    ['name' => 'Port of Tanjung Priok', 'country_code' => 'ID', 'latitude' => -6.1100, 'longitude' => 106.8800],
];

foreach($ports as $p) {
    Port::updateOrCreate(
        ['name' => $p['name'], 'country_code' => $p['country_code']],
        ['latitude' => $p['latitude'], 'longitude' => $p['longitude']]
    );
}
echo "Ports Synced! Total: " . Port::count() . "\n";
