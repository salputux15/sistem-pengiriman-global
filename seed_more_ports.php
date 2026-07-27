<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Port;
use Illuminate\Database\Eloquent\Model;

Model::unguard();

$ports = [
    // US Ports
    ['name' => 'Port of Los Angeles', 'country' => 'US', 'lat' => 33.7288, 'lng' => -118.2620],
    ['name' => 'Port of Long Beach', 'country' => 'US', 'lat' => 33.7541, 'lng' => -118.2155],
    ['name' => 'Port of New York and New Jersey', 'country' => 'US', 'lat' => 40.6698, 'lng' => -74.0450],
    ['name' => 'Port of Savannah', 'country' => 'US', 'lat' => 32.1287, 'lng' => -81.1449],
    ['name' => 'Port of Houston', 'country' => 'US', 'lat' => 29.7397, 'lng' => -95.2759],
    ['name' => 'Port of Seattle', 'country' => 'US', 'lat' => 47.6033, 'lng' => -122.3444],
    ['name' => 'Port of Miami', 'country' => 'US', 'lat' => 25.7788, 'lng' => -80.1780],
    
    // CN Ports
    ['name' => 'Port of Shanghai', 'country' => 'CN', 'lat' => 31.2222, 'lng' => 121.4581],
    ['name' => 'Port of Ningbo-Zhoushan', 'country' => 'CN', 'lat' => 29.8683, 'lng' => 121.5439],
    ['name' => 'Port of Shenzhen', 'country' => 'CN', 'lat' => 22.5028, 'lng' => 113.8822],
    ['name' => 'Port of Guangzhou', 'country' => 'CN', 'lat' => 22.7214, 'lng' => 113.5656],
    ['name' => 'Port of Qingdao', 'country' => 'CN', 'lat' => 36.0671, 'lng' => 120.3826],
    ['name' => 'Port of Tianjin', 'country' => 'CN', 'lat' => 38.9733, 'lng' => 117.7533],

    // DE Ports
    ['name' => 'Port of Hamburg', 'country' => 'DE', 'lat' => 53.5488, 'lng' => 9.9872],
    ['name' => 'Port of Bremen/Bremerhaven', 'country' => 'DE', 'lat' => 53.5661, 'lng' => 8.5668],
    ['name' => 'Port of Wilhelmshaven', 'country' => 'DE', 'lat' => 53.5786, 'lng' => 8.1408],
    ['name' => 'Port of Rostock', 'country' => 'DE', 'lat' => 54.1481, 'lng' => 12.1158],

    // ID Ports
    ['name' => 'Port of Tanjung Priok', 'country' => 'ID', 'lat' => -6.1100, 'lng' => 106.8800],
    ['name' => 'Port of Tanjung Perak', 'country' => 'ID', 'lat' => -7.1983, 'lng' => 112.7328],
    ['name' => 'Port of Belawan', 'country' => 'ID', 'lat' => -3.7844, 'lng' => 98.6881],
    ['name' => 'Port of Makassar', 'country' => 'ID', 'lat' => -5.1278, 'lng' => 119.4075],
    ['name' => 'Port of Semarang (Tanjung Emas)', 'country' => 'ID', 'lat' => -6.9458, 'lng' => 110.4222],
    ['name' => 'Port of Bitung', 'country' => 'ID', 'lat' => 1.4422, 'lng' => 125.1911],

    // AU Ports
    ['name' => 'Port of Sydney', 'country' => 'AU', 'lat' => -33.8568, 'lng' => 151.2153],
    ['name' => 'Port of Melbourne', 'country' => 'AU', 'lat' => -37.8286, 'lng' => 144.9189],
    ['name' => 'Port of Brisbane', 'country' => 'AU', 'lat' => -27.3820, 'lng' => 153.1678],
    ['name' => 'Port of Fremantle', 'country' => 'AU', 'lat' => -32.0461, 'lng' => 115.7423],
    ['name' => 'Port of Hedland', 'country' => 'AU', 'lat' => -20.3117, 'lng' => 118.5772],

    // JP Ports
    ['name' => 'Port of Tokyo', 'country' => 'JP', 'lat' => 35.6190, 'lng' => 139.7788],
    ['name' => 'Port of Yokohama', 'country' => 'JP', 'lat' => 35.4503, 'lng' => 139.6469],
    ['name' => 'Port of Kobe', 'country' => 'JP', 'lat' => 34.6714, 'lng' => 135.2106],
    ['name' => 'Port of Nagoya', 'country' => 'JP', 'lat' => 35.0877, 'lng' => 136.8778],

    // Others
    ['name' => 'Port of Singapore', 'country' => 'SG', 'lat' => 1.264, 'lng' => 103.840],
    ['name' => 'Port of Rotterdam', 'country' => 'NL', 'lat' => 51.8850, 'lng' => 4.2867],
    ['name' => 'Port of Antwerp', 'country' => 'BE', 'lat' => 51.2667, 'lng' => 4.3167],
    ['name' => 'Port of Jebel Ali', 'country' => 'AE', 'lat' => 25.0113, 'lng' => 55.0561],
    ['name' => 'Port of Busan', 'country' => 'KR', 'lat' => 35.1054, 'lng' => 129.0436],
];

echo "Seeding additional major ports...\n";
foreach ($ports as $p) {
    Port::updateOrCreate(
        ['name' => $p['name'], 'country_code' => $p['country']],
        ['latitude' => $p['lat'], 'longitude' => $p['lng']]
    );
}
echo "Total Ports in DB: " . Port::count() . "\n";
