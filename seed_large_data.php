<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Country;
use App\Models\Port;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Model;

Model::unguard();

echo "Fetching Countries from raw JSON...\n";
// Since restcountries API had issues, we fetch from a reliable static github raw JSON for countries
$countriesUrl = "https://raw.githubusercontent.com/mledoze/countries/master/countries.json";
$response = Http::withoutVerifying()->get($countriesUrl);
if ($response->successful()) {
    $data = $response->json();
    $count = 0;
    foreach ($data as $c) {
        if (isset($c["cca2"]) && isset($c["name"]["common"])) {
            Country::updateOrCreate(
                ["code" => $c["cca2"]],
                [
                    "name" => $c["name"]["common"],
                    "population" => 0, // Simplified for this dataset
                    "region" => $c["region"] ?? null,
                    "currency" => !empty($c["currencies"]) ? array_keys($c["currencies"])[0] : null,
                    "language" => !empty($c["languages"]) ? array_values($c["languages"])[0] : null,
                    "latitude" => $c["latlng"][0] ?? null,
                    "longitude" => $c["latlng"][1] ?? null,
                ]
            );
            $count++;
        }
    }
    echo "Countries Synced! Total new: $count. Total in DB: " . Country::count() . "\n";
} else {
    echo "Failed to fetch countries.\n";
}

echo "Fetching Ports...\n";
$portsUrl = "https://raw.githubusercontent.com/tayljordan/ports/master/ports.json";
$response = Http::withoutVerifying()->get($portsUrl);
if ($response->successful()) {
    $data = $response->json();
    $count = 0;
    if (isset($data["ports"]) && is_array($data["ports"])) {
        // Prepare country map for fast lookup
        $countryMap = Country::pluck('code', 'name')->mapWithKeys(function($code, $name) {
            return [strtolower($name) => $code];
        })->toArray();
        
        foreach ($data["ports"] as $p) {
            if (isset($p["wpi_port_name"]) && isset($p["country"]) && isset($p["latitude"]) && isset($p["longitude"])) {
                $cname = strtolower($p["country"]);
                // Handle some mismatches
                if ($cname == "united states") $cname = "united states"; // Example
                
                $ccode = $countryMap[$cname] ?? null;
                
                if ($ccode) {
                    Port::updateOrCreate(
                        ["name" => ucwords(strtolower($p["wpi_port_name"])), "country_code" => $ccode],
                        [
                            "latitude" => $p["latitude"],
                            "longitude" => $p["longitude"]
                        ]
                    );
                    $count++;
                }
            }
        }
    }
    echo "Ports Synced! Total new (mapped): $count. Total in DB: " . Port::count() . "\n";
} else {
    echo "Failed to fetch ports. Fallback to dummy data.\n";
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
    echo "Dummy Ports Synced! Total in DB: " . Port::count() . "\n";
}
