<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Port;
use Illuminate\Database\Eloquent\Model;

Model::unguard();

// Truncate and re-seed with accurate WPI coordinates
Port::truncate();

$ports = [
    // === INDONESIA (ID) ===
    ['name' => 'Tanjung Priok', 'country_code' => 'ID', 'latitude' => -6.1077, 'longitude' => 106.8834],
    ['name' => 'Tanjung Perak', 'country_code' => 'ID', 'latitude' => -7.1974, 'longitude' => 112.7388],
    ['name' => 'Belawan', 'country_code' => 'ID', 'latitude' => 3.7889, 'longitude' => 98.6783],
    ['name' => 'Tanjung Emas (Semarang)', 'country_code' => 'ID', 'latitude' => -6.9634, 'longitude' => 110.4104],
    ['name' => 'Makassar (Soekarno-Hatta)', 'country_code' => 'ID', 'latitude' => -5.1310, 'longitude' => 119.4057],
    ['name' => 'Balikpapan', 'country_code' => 'ID', 'latitude' => -1.2654, 'longitude' => 116.8312],
    ['name' => 'Bitung', 'country_code' => 'ID', 'latitude' => 1.4439, 'longitude' => 125.1867],
    ['name' => 'Banjarmasin (Trisakti)', 'country_code' => 'ID', 'latitude' => -3.3214, 'longitude' => 114.5942],
    ['name' => 'Panjang (Lampung)', 'country_code' => 'ID', 'latitude' => -5.4620, 'longitude' => 105.2943],
    ['name' => 'Pontianak', 'country_code' => 'ID', 'latitude' => -0.0158, 'longitude' => 109.3417],
    ['name' => 'Dumai', 'country_code' => 'ID', 'latitude' => 1.6869, 'longitude' => 101.4616],
    ['name' => 'Ambon', 'country_code' => 'ID', 'latitude' => -3.6509, 'longitude' => 128.2208],

    // === UNITED STATES (US) ===
    ['name' => 'Port of Los Angeles', 'country_code' => 'US', 'latitude' => 33.7395, 'longitude' => -118.2734],
    ['name' => 'Port of Long Beach', 'country_code' => 'US', 'latitude' => 33.7626, 'longitude' => -118.2181],
    ['name' => 'Port of New York & New Jersey', 'country_code' => 'US', 'latitude' => 40.6501, 'longitude' => -74.0431],
    ['name' => 'Port of Savannah', 'country_code' => 'US', 'latitude' => 32.0835, 'longitude' => -81.0998],
    ['name' => 'Port of Seattle', 'country_code' => 'US', 'latitude' => 47.5989, 'longitude' => -122.3461],
    ['name' => 'Port of Houston', 'country_code' => 'US', 'latitude' => 29.7279, 'longitude' => -95.2805],
    ['name' => 'Port of Miami', 'country_code' => 'US', 'latitude' => 25.7749, 'longitude' => -80.1722],
    ['name' => 'Port of New Orleans', 'country_code' => 'US', 'latitude' => 29.9455, 'longitude' => -90.0580],
    ['name' => 'Port of Baltimore', 'country_code' => 'US', 'latitude' => 39.2724, 'longitude' => -76.5836],
    ['name' => 'Port of Charleston', 'country_code' => 'US', 'latitude' => 32.7682, 'longitude' => -79.9254],
    ['name' => 'Port of Norfolk (Virginia)', 'country_code' => 'US', 'latitude' => 36.9243, 'longitude' => -76.2980],
    ['name' => 'Port of Oakland', 'country_code' => 'US', 'latitude' => 37.7952, 'longitude' => -122.2815],

    // === CHINA (CN) ===
    ['name' => 'Shanghai Port', 'country_code' => 'CN', 'latitude' => 31.3929, 'longitude' => 121.5633],
    ['name' => 'Ningbo-Zhoushan Port', 'country_code' => 'CN', 'latitude' => 29.9559, 'longitude' => 121.9584],
    ['name' => 'Shenzhen (Yantian)', 'country_code' => 'CN', 'latitude' => 22.5726, 'longitude' => 114.2705],
    ['name' => 'Guangzhou (Nansha)', 'country_code' => 'CN', 'latitude' => 22.7457, 'longitude' => 113.6078],
    ['name' => 'Qingdao Port', 'country_code' => 'CN', 'latitude' => 36.0756, 'longitude' => 120.2948],
    ['name' => 'Tianjin Port (Xingang)', 'country_code' => 'CN', 'latitude' => 38.9982, 'longitude' => 117.7245],
    ['name' => 'Dalian Port', 'country_code' => 'CN', 'latitude' => 38.9173, 'longitude' => 121.6431],
    ['name' => 'Xiamen Port', 'country_code' => 'CN', 'latitude' => 24.4797, 'longitude' => 118.0674],

    // === GERMANY (DE) ===
    ['name' => 'Port of Hamburg', 'country_code' => 'DE', 'latitude' => 53.5462, 'longitude' => 9.9682],
    ['name' => 'Port of Bremerhaven', 'country_code' => 'DE', 'latitude' => 53.5435, 'longitude' => 8.5718],
    ['name' => 'Port of Bremen', 'country_code' => 'DE', 'latitude' => 53.0758, 'longitude' => 8.8072],
    ['name' => 'Port of Rostock', 'country_code' => 'DE', 'latitude' => 54.1498, 'longitude' => 12.1008],
    ['name' => 'Port of Wilhelmshaven', 'country_code' => 'DE', 'latitude' => 53.5251, 'longitude' => 8.1528],

    // === AUSTRALIA (AU) ===
    ['name' => 'Port of Melbourne', 'country_code' => 'AU', 'latitude' => -37.8238, 'longitude' => 144.9173],
    ['name' => 'Port Botany (Sydney)', 'country_code' => 'AU', 'latitude' => -33.9651, 'longitude' => 151.2147],
    ['name' => 'Port of Brisbane', 'country_code' => 'AU', 'latitude' => -27.3840, 'longitude' => 153.1721],
    ['name' => 'Fremantle Port', 'country_code' => 'AU', 'latitude' => -32.0560, 'longitude' => 115.7428],
    ['name' => 'Port Hedland', 'country_code' => 'AU', 'latitude' => -20.3180, 'longitude' => 118.5988],
    ['name' => 'Port of Adelaide (Outer Harbor)', 'country_code' => 'AU', 'latitude' => -34.8298, 'longitude' => 138.4955],
    ['name' => 'Port of Darwin', 'country_code' => 'AU', 'latitude' => -12.4634, 'longitude' => 130.8456],

    // === JAPAN (JP) ===
    ['name' => 'Port of Yokohama', 'country_code' => 'JP', 'latitude' => 35.4440, 'longitude' => 139.6434],
    ['name' => 'Port of Nagoya', 'country_code' => 'JP', 'latitude' => 35.0623, 'longitude' => 136.8850],
    ['name' => 'Port of Kobe', 'country_code' => 'JP', 'latitude' => 34.6774, 'longitude' => 135.1921],
    ['name' => 'Port of Osaka', 'country_code' => 'JP', 'latitude' => 34.6549, 'longitude' => 135.4000],
    ['name' => 'Port of Tokyo', 'country_code' => 'JP', 'latitude' => 35.6162, 'longitude' => 139.7726],
    ['name' => 'Port of Hakata (Fukuoka)', 'country_code' => 'JP', 'latitude' => 33.5982, 'longitude' => 130.3916],

    // === SOUTH KOREA (KR) ===
    ['name' => 'Port of Busan', 'country_code' => 'KR', 'latitude' => 35.0969, 'longitude' => 129.0467],
    ['name' => 'Port of Incheon', 'country_code' => 'KR', 'latitude' => 37.4578, 'longitude' => 126.5962],
    ['name' => 'Port of Gwangyang', 'country_code' => 'KR', 'latitude' => 34.9217, 'longitude' => 127.6934],
    ['name' => 'Port of Ulsan', 'country_code' => 'KR', 'latitude' => 35.4937, 'longitude' => 129.4117],
    ['name' => 'Port of Pyeongtaek', 'country_code' => 'KR', 'latitude' => 36.9791, 'longitude' => 126.8258],

    // === SINGAPORE (SG) ===
    ['name' => 'Port of Singapore (Jurong)', 'country_code' => 'SG', 'latitude' => 1.2700, 'longitude' => 103.7100],
    ['name' => 'Port of Singapore (Tanjong Pagar)', 'country_code' => 'SG', 'latitude' => 1.2655, 'longitude' => 103.8484],
    ['name' => 'Port of Singapore (Pasir Panjang)', 'country_code' => 'SG', 'latitude' => 1.2844, 'longitude' => 103.7877],

    // === NETHERLANDS (NL) ===
    ['name' => 'Port of Rotterdam (Europoort)', 'country_code' => 'NL', 'latitude' => 51.9010, 'longitude' => 4.1297],
    ['name' => 'Port of Amsterdam', 'country_code' => 'NL', 'latitude' => 52.3810, 'longitude' => 4.8943],

    // === BELGIUM (BE) ===
    ['name' => 'Port of Antwerp', 'country_code' => 'BE', 'latitude' => 51.2702, 'longitude' => 4.3889],
    ['name' => 'Port of Zeebrugge', 'country_code' => 'BE', 'latitude' => 51.3433, 'longitude' => 3.2006],

    // === UAE (AE) ===
    ['name' => 'Jebel Ali Port', 'country_code' => 'AE', 'latitude' => 25.0120, 'longitude' => 55.0610],
    ['name' => 'Port Rashid (Dubai)', 'country_code' => 'AE', 'latitude' => 25.2564, 'longitude' => 55.2798],
    ['name' => 'Port of Abu Dhabi (Zayed Port)', 'country_code' => 'AE', 'latitude' => 24.4875, 'longitude' => 54.3574],

    // === MALAYSIA (MY) ===
    ['name' => 'Port Klang (Northport)', 'country_code' => 'MY', 'latitude' => 3.0002, 'longitude' => 101.3756],
    ['name' => 'Port Klang (Westports)', 'country_code' => 'MY', 'latitude' => 2.9694, 'longitude' => 101.3388],
    ['name' => 'Port of Penang', 'country_code' => 'MY', 'latitude' => 5.4100, 'longitude' => 100.3490],
    ['name' => 'Port of Johor (Pasir Gudang)', 'country_code' => 'MY', 'latitude' => 1.4546, 'longitude' => 103.8877],
    ['name' => 'Port of Tanjung Pelepas', 'country_code' => 'MY', 'latitude' => 1.3632, 'longitude' => 103.5517],

    // === INDIA (IN) ===
    ['name' => 'Jawaharlal Nehru Port (JNPT)', 'country_code' => 'IN', 'latitude' => 18.9412, 'longitude' => 72.9435],
    ['name' => 'Mundra Port', 'country_code' => 'IN', 'latitude' => 22.7342, 'longitude' => 69.7094],
    ['name' => 'Chennai Port', 'country_code' => 'IN', 'latitude' => 13.0848, 'longitude' => 80.2903],
    ['name' => 'Vishakhapatnam Port', 'country_code' => 'IN', 'latitude' => 17.7101, 'longitude' => 83.2977],
    ['name' => 'Kochi Port', 'country_code' => 'IN', 'latitude' => 9.9680, 'longitude' => 76.2673],
    ['name' => 'Kolkata Port', 'country_code' => 'IN', 'latitude' => 22.5697, 'longitude' => 88.3052],

    // === BRAZIL (BR) ===
    ['name' => 'Port of Santos', 'country_code' => 'BR', 'latitude' => -23.9567, 'longitude' => -46.3328],
    ['name' => 'Port of Paranagua', 'country_code' => 'BR', 'latitude' => -25.5122, 'longitude' => -48.5078],
    ['name' => 'Port of Rio de Janeiro', 'country_code' => 'BR', 'latitude' => -22.8910, 'longitude' => -43.1857],

    // === UK (GB) ===
    ['name' => 'Port of Felixstowe', 'country_code' => 'GB', 'latitude' => 51.9612, 'longitude' => 1.3156],
    ['name' => 'Port of Southampton', 'country_code' => 'GB', 'latitude' => 50.8920, 'longitude' => -1.4048],
    ['name' => 'Port of London (Tilbury)', 'country_code' => 'GB', 'latitude' => 51.4627, 'longitude' => 0.3575],

    // === CANADA (CA) ===
    ['name' => 'Port of Vancouver', 'country_code' => 'CA', 'latitude' => 49.2967, 'longitude' => -123.1119],
    ['name' => 'Port of Montreal', 'country_code' => 'CA', 'latitude' => 45.5548, 'longitude' => -73.5279],
    ['name' => 'Port of Prince Rupert', 'country_code' => 'CA', 'latitude' => 54.3144, 'longitude' => -130.3226],

    // === SAUDI ARABIA (SA) ===
    ['name' => 'King Abdullah Port', 'country_code' => 'SA', 'latitude' => 22.6012, 'longitude' => 38.9838],
    ['name' => 'Jeddah Islamic Port', 'country_code' => 'SA', 'latitude' => 21.5038, 'longitude' => 39.1506],
    ['name' => 'Dammam Port (King Abdulaziz)', 'country_code' => 'SA', 'latitude' => 26.4354, 'longitude' => 50.0981],

    // === FRANCE (FR) ===
    ['name' => 'Port of Le Havre', 'country_code' => 'FR', 'latitude' => 49.4944, 'longitude' => 0.1079],
    ['name' => 'Port of Marseille (Fos)', 'country_code' => 'FR', 'latitude' => 43.4080, 'longitude' => 4.9555],

    // === SPAIN (ES) ===
    ['name' => 'Port of Valencia', 'country_code' => 'ES', 'latitude' => 39.4437, 'longitude' => -0.3223],
    ['name' => 'Port of Barcelona', 'country_code' => 'ES', 'latitude' => 41.3561, 'longitude' => 2.1669],
    ['name' => 'Port of Algeciras', 'country_code' => 'ES', 'latitude' => 36.1197, 'longitude' => -5.4424],

    // === SOUTH AFRICA (ZA) ===
    ['name' => 'Port of Durban', 'country_code' => 'ZA', 'latitude' => -29.8650, 'longitude' => 31.0341],
    ['name' => 'Port of Cape Town', 'country_code' => 'ZA', 'latitude' => -33.9028, 'longitude' => 18.4323],

    // === EGYPT (EG) ===
    ['name' => 'Port Said East', 'country_code' => 'EG', 'latitude' => 31.2625, 'longitude' => 32.3200],
    ['name' => 'Port of Alexandria', 'country_code' => 'EG', 'latitude' => 31.1975, 'longitude' => 29.8790],
];

foreach ($ports as $p) {
    Port::create($p);
}

echo "Total ports seeded: " . Port::count() . "\n";

// Show sample by country
$byCo = Port::groupBy('country_code')->selectRaw('country_code, count(*) as cnt')->get();
foreach ($byCo as $r) {
    echo "  {$r->country_code}: {$r->cnt} ports\n";
}
