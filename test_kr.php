<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Country;
use App\Models\Port;

$countries = Country::orderBy('code')->pluck('code')->toArray();
$portsExist = Port::distinct()->pluck('country_code')->toArray();
$missing = array_diff($countries, $portsExist);

echo "Total countries: " . count($countries) . "\n";
echo "Countries with ports: " . count($portsExist) . "\n";
echo "Countries WITHOUT ports (" . count($missing) . "):\n";
foreach ($missing as $c) {
    $name = Country::where('code', $c)->value('name');
    echo "  $c - $name\n";
}
