<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Port;
use Illuminate\Database\Eloquent\Model;

Model::unguard();

// Additional ports for all remaining countries
// Skipping landlocked countries and tiny territories with no real ports
$ports = [
    // AF - Afghanistan (no coast, skip)
    // AG - Antigua and Barbuda
    ['name' => 'St. John\'s Harbour', 'country_code' => 'AG', 'latitude' => 17.1173, 'longitude' => -61.8456],
    // AI - Anguilla
    ['name' => 'Road Bay Harbour', 'country_code' => 'AI', 'latitude' => 18.2079, 'longitude' => -63.0506],
    // AL - Albania
    ['name' => 'Port of Durres', 'country_code' => 'AL', 'latitude' => 41.3170, 'longitude' => 19.4508],
    // AO - Angola
    ['name' => 'Port of Luanda', 'country_code' => 'AO', 'latitude' => -8.7936, 'longitude' => 13.2304],
    ['name' => 'Port of Lobito', 'country_code' => 'AO', 'latitude' => -12.3545, 'longitude' => 13.5461],
    // AR - Argentina
    ['name' => 'Port of Buenos Aires', 'country_code' => 'AR', 'latitude' => -34.5883, 'longitude' => -58.3664],
    ['name' => 'Port of Bahia Blanca', 'country_code' => 'AR', 'latitude' => -38.7193, 'longitude' => -62.2778],
    ['name' => 'Port of Rosario', 'country_code' => 'AR', 'latitude' => -32.9442, 'longitude' => -60.6305],
    // AS - American Samoa
    ['name' => 'Port of Pago Pago', 'country_code' => 'AS', 'latitude' => -14.2793, 'longitude' => -170.6975],
    // AW - Aruba
    ['name' => 'Port of Oranjestad', 'country_code' => 'AW', 'latitude' => 12.5211, 'longitude' => -70.0358],
    // AZ - Azerbaijan
    ['name' => 'Port of Baku', 'country_code' => 'AZ', 'latitude' => 40.3667, 'longitude' => 49.8578],
    // BA - Bosnia and Herzegovina
    ['name' => 'Port of Neum', 'country_code' => 'BA', 'latitude' => 42.9226, 'longitude' => 17.6131],
    // BB - Barbados
    ['name' => 'Bridgetown Harbour', 'country_code' => 'BB', 'latitude' => 13.0991, 'longitude' => -59.6279],
    // BD - Bangladesh
    ['name' => 'Port of Chittagong', 'country_code' => 'BD', 'latitude' => 22.3293, 'longitude' => 91.8186],
    ['name' => 'Mongla Port', 'country_code' => 'BD', 'latitude' => 22.4790, 'longitude' => 89.5904],
    // BG - Bulgaria
    ['name' => 'Port of Varna', 'country_code' => 'BG', 'latitude' => 43.1947, 'longitude' => 27.9178],
    ['name' => 'Port of Burgas', 'country_code' => 'BG', 'latitude' => 42.4918, 'longitude' => 27.4669],
    // BH - Bahrain
    ['name' => 'Khalifa Bin Salman Port', 'country_code' => 'BH', 'latitude' => 26.1610, 'longitude' => 50.5104],
    // BJ - Benin
    ['name' => 'Port of Cotonou', 'country_code' => 'BJ', 'latitude' => 6.3548, 'longitude' => 2.4174],
    // BM - Bermuda
    ['name' => 'Port of Hamilton', 'country_code' => 'BM', 'latitude' => 32.2967, 'longitude' => -64.7834],
    // BN - Brunei
    ['name' => 'Muara Port', 'country_code' => 'BN', 'latitude' => 5.0264, 'longitude' => 115.0683],
    // BS - Bahamas
    ['name' => 'Nassau Container Port', 'country_code' => 'BS', 'latitude' => 25.0897, 'longitude' => -77.3397],
    ['name' => 'Freeport Harbour', 'country_code' => 'BS', 'latitude' => 26.5149, 'longitude' => -78.6945],
    // BZ - Belize
    ['name' => 'Port of Belize City', 'country_code' => 'BZ', 'latitude' => 17.4952, 'longitude' => -88.2002],
    // CD - DR Congo
    ['name' => 'Port of Matadi', 'country_code' => 'CD', 'latitude' => -5.8224, 'longitude' => 13.4601],
    // CG - Congo
    ['name' => 'Port of Pointe-Noire', 'country_code' => 'CG', 'latitude' => -4.7789, 'longitude' => 11.8631],
    // CI - Ivory Coast
    ['name' => 'Port of Abidjan', 'country_code' => 'CI', 'latitude' => 5.2914, 'longitude' => -4.0149],
    ['name' => 'Port of San Pedro', 'country_code' => 'CI', 'latitude' => 4.7452, 'longitude' => -6.6376],
    // CK - Cook Islands
    ['name' => 'Port of Avarua', 'country_code' => 'CK', 'latitude' => -21.2050, 'longitude' => -159.7737],
    // CL - Chile
    ['name' => 'Port of Valparaiso', 'country_code' => 'CL', 'latitude' => -33.0267, 'longitude' => -71.6199],
    ['name' => 'Port of San Antonio', 'country_code' => 'CL', 'latitude' => -33.5861, 'longitude' => -71.6001],
    ['name' => 'Port of Iquique', 'country_code' => 'CL', 'latitude' => -20.2055, 'longitude' => -70.1493],
    // CM - Cameroon
    ['name' => 'Port of Douala', 'country_code' => 'CM', 'latitude' => 4.0489, 'longitude' => 9.6864],
    // CO - Colombia
    ['name' => 'Port of Cartagena', 'country_code' => 'CO', 'latitude' => 10.3908, 'longitude' => -75.4890],
    ['name' => 'Port of Buenaventura', 'country_code' => 'CO', 'latitude' => 3.8839, 'longitude' => -77.0673],
    ['name' => 'Port of Santa Marta', 'country_code' => 'CO', 'latitude' => 11.2480, 'longitude' => -74.2180],
    // CR - Costa Rica
    ['name' => 'Port of Limon', 'country_code' => 'CR', 'latitude' => 9.9919, 'longitude' => -83.0259],
    // CU - Cuba
    ['name' => 'Port of Havana', 'country_code' => 'CU', 'latitude' => 23.1473, 'longitude' => -82.3487],
    ['name' => 'Port of Cienfuegos', 'country_code' => 'CU', 'latitude' => 22.1367, 'longitude' => -80.4487],
    // CV - Cape Verde
    ['name' => 'Port of Praia', 'country_code' => 'CV', 'latitude' => 14.9181, 'longitude' => -23.5142],
    ['name' => 'Port of Mindelo', 'country_code' => 'CV', 'latitude' => 16.8905, 'longitude' => -25.0006],
    // CW - Curacao
    ['name' => 'Port of Willemstad', 'country_code' => 'CW', 'latitude' => 12.1196, 'longitude' => -68.9393],
    // CY - Cyprus
    ['name' => 'Port of Limassol', 'country_code' => 'CY', 'latitude' => 34.6589, 'longitude' => 33.0396],
    ['name' => 'Port of Larnaca', 'country_code' => 'CY', 'latitude' => 34.9199, 'longitude' => 33.6291],
    // DJ - Djibouti
    ['name' => 'Port of Djibouti', 'country_code' => 'DJ', 'latitude' => 11.6058, 'longitude' => 43.1420],
    ['name' => 'Doraleh Container Terminal', 'country_code' => 'DJ', 'latitude' => 11.5778, 'longitude' => 43.0830],
    // DK - Denmark
    ['name' => 'Port of Copenhagen', 'country_code' => 'DK', 'latitude' => 55.6784, 'longitude' => 12.5906],
    ['name' => 'Port of Aarhus', 'country_code' => 'DK', 'latitude' => 56.1531, 'longitude' => 10.2160],
    // DM - Dominica
    ['name' => 'Port of Roseau', 'country_code' => 'DM', 'latitude' => 15.2976, 'longitude' => -61.3873],
    // DO - Dominican Republic
    ['name' => 'Port of Santo Domingo', 'country_code' => 'DO', 'latitude' => 18.4735, 'longitude' => -69.8940],
    ['name' => 'Port of Caucedo', 'country_code' => 'DO', 'latitude' => 18.4250, 'longitude' => -69.6258],
    // DZ - Algeria
    ['name' => 'Port of Algiers', 'country_code' => 'DZ', 'latitude' => 36.7739, 'longitude' => 3.0534],
    ['name' => 'Port of Oran', 'country_code' => 'DZ', 'latitude' => 35.7219, 'longitude' => -0.6406],
    // EC - Ecuador
    ['name' => 'Port of Guayaquil', 'country_code' => 'EC', 'latitude' => -2.1894, 'longitude' => -79.8891],
    ['name' => 'Puerto Bolivar', 'country_code' => 'EC', 'latitude' => -3.2704, 'longitude' => -80.0007],
    // EE - Estonia
    ['name' => 'Port of Tallinn', 'country_code' => 'EE', 'latitude' => 59.4389, 'longitude' => 24.7514],
    // ER - Eritrea
    ['name' => 'Port of Massawa', 'country_code' => 'ER', 'latitude' => 15.6076, 'longitude' => 39.4658],
    // ET - Ethiopia
    ['name' => 'Dry Port of Mojo', 'country_code' => 'ET', 'latitude' => 8.5967, 'longitude' => 39.1195],
    // FI - Finland
    ['name' => 'Port of Helsinki', 'country_code' => 'FI', 'latitude' => 60.1599, 'longitude' => 24.9558],
    ['name' => 'Port of HaminaKotka', 'country_code' => 'FI', 'latitude' => 60.5647, 'longitude' => 26.9396],
    // FJ - Fiji
    ['name' => 'Port of Suva', 'country_code' => 'FJ', 'latitude' => -18.1414, 'longitude' => 178.4239],
    ['name' => 'Port of Lautoka', 'country_code' => 'FJ', 'latitude' => -17.6050, 'longitude' => 177.4476],
    // FK - Falkland Islands
    ['name' => 'Stanley Harbour', 'country_code' => 'FK', 'latitude' => -51.6938, 'longitude' => -57.8628],
    // FM - Micronesia
    ['name' => 'Port of Pohnpei', 'country_code' => 'FM', 'latitude' => 6.9628, 'longitude' => 158.2085],
    // GA - Gabon
    ['name' => 'Port of Libreville', 'country_code' => 'GA', 'latitude' => 0.3955, 'longitude' => 9.4673],
    ['name' => 'Port of Port-Gentil', 'country_code' => 'GA', 'latitude' => -0.7173, 'longitude' => 8.7820],
    // GD - Grenada
    ['name' => 'St. George\'s Harbour', 'country_code' => 'GD', 'latitude' => 12.0512, 'longitude' => -61.7506],
    // GE - Georgia
    ['name' => 'Port of Poti', 'country_code' => 'GE', 'latitude' => 42.1534, 'longitude' => 41.6706],
    ['name' => 'Port of Batumi', 'country_code' => 'GE', 'latitude' => 41.6530, 'longitude' => 41.6461],
    // GH - Ghana
    ['name' => 'Port of Tema', 'country_code' => 'GH', 'latitude' => 5.6320, 'longitude' => -0.0161],
    ['name' => 'Port of Takoradi', 'country_code' => 'GH', 'latitude' => 4.8889, 'longitude' => -1.7480],
    // GI - Gibraltar
    ['name' => 'Port of Gibraltar', 'country_code' => 'GI', 'latitude' => 36.1401, 'longitude' => -5.3537],
    // GL - Greenland
    ['name' => 'Port of Nuuk', 'country_code' => 'GL', 'latitude' => 64.1819, 'longitude' => -51.7303],
    // GM - Gambia
    ['name' => 'Port of Banjul', 'country_code' => 'GM', 'latitude' => 13.4541, 'longitude' => -16.5894],
    // GN - Guinea
    ['name' => 'Port of Conakry', 'country_code' => 'GN', 'latitude' => 9.5343, 'longitude' => -13.7164],
    // GQ - Equatorial Guinea
    ['name' => 'Port of Malabo', 'country_code' => 'GQ', 'latitude' => 3.7504, 'longitude' => 8.7900],
    // GR - Greece
    ['name' => 'Port of Piraeus', 'country_code' => 'GR', 'latitude' => 37.9479, 'longitude' => 23.6455],
    ['name' => 'Port of Thessaloniki', 'country_code' => 'GR', 'latitude' => 40.6490, 'longitude' => 22.9382],
    // GT - Guatemala
    ['name' => 'Puerto Quetzal', 'country_code' => 'GT', 'latitude' => 13.9273, 'longitude' => -90.7992],
    ['name' => 'Puerto Barrios', 'country_code' => 'GT', 'latitude' => 15.7281, 'longitude' => -88.5998],
    // GU - Guam
    ['name' => 'Port of Guam (Apra Harbor)', 'country_code' => 'GU', 'latitude' => 13.4443, 'longitude' => 144.6557],
    // GW - Guinea-Bissau
    ['name' => 'Port of Bissau', 'country_code' => 'GW', 'latitude' => 11.8636, 'longitude' => -15.5977],
    // GY - Guyana
    ['name' => 'Port of Georgetown', 'country_code' => 'GY', 'latitude' => 6.8049, 'longitude' => -58.1690],
    // HK - Hong Kong
    ['name' => 'Hong Kong Kwai Tsing Terminal', 'country_code' => 'HK', 'latitude' => 22.3646, 'longitude' => 114.1311],
    ['name' => 'Hong Kong Stonecutters Island', 'country_code' => 'HK', 'latitude' => 22.3294, 'longitude' => 114.1315],
    // HN - Honduras
    ['name' => 'Puerto Cortes', 'country_code' => 'HN', 'latitude' => 15.8473, 'longitude' => -87.9503],
    // HR - Croatia
    ['name' => 'Port of Rijeka', 'country_code' => 'HR', 'latitude' => 45.3268, 'longitude' => 14.4500],
    ['name' => 'Port of Split', 'country_code' => 'HR', 'latitude' => 43.5062, 'longitude' => 16.4369],
    // HT - Haiti
    ['name' => 'Port of Port-au-Prince', 'country_code' => 'HT', 'latitude' => 18.5413, 'longitude' => -72.3475],
    // IE - Ireland
    ['name' => 'Port of Dublin', 'country_code' => 'IE', 'latitude' => 53.3476, 'longitude' => -6.2248],
    ['name' => 'Port of Cork', 'country_code' => 'IE', 'latitude' => 51.8500, 'longitude' => -8.2935],
    // IL - Israel
    ['name' => 'Port of Haifa', 'country_code' => 'IL', 'latitude' => 32.8219, 'longitude' => 34.9813],
    ['name' => 'Port of Ashdod', 'country_code' => 'IL', 'latitude' => 31.8062, 'longitude' => 34.6505],
    // IO - British Indian Ocean Territory
    ['name' => 'Diego Garcia Anchorage', 'country_code' => 'IO', 'latitude' => -7.3068, 'longitude' => 72.4107],
    // IQ - Iraq
    ['name' => 'Port of Umm Qasr', 'country_code' => 'IQ', 'latitude' => 30.0287, 'longitude' => 47.9345],
    // IR - Iran
    ['name' => 'Port of Bandar Abbas', 'country_code' => 'IR', 'latitude' => 27.1905, 'longitude' => 56.2694],
    ['name' => 'Port of Imam Khomeini', 'country_code' => 'IR', 'latitude' => 30.4367, 'longitude' => 49.0783],
    ['name' => 'Chabahar Port', 'country_code' => 'IR', 'latitude' => 25.2974, 'longitude' => 60.6399],
    // IS - Iceland
    ['name' => 'Port of Reykjavik', 'country_code' => 'IS', 'latitude' => 64.1540, 'longitude' => -21.9543],
    // IT - Italy
    ['name' => 'Port of Gioia Tauro', 'country_code' => 'IT', 'latitude' => 38.4300, 'longitude' => 15.8979],
    ['name' => 'Port of Genoa', 'country_code' => 'IT', 'latitude' => 44.4088, 'longitude' => 8.9187],
    ['name' => 'Port of La Spezia', 'country_code' => 'IT', 'latitude' => 44.0920, 'longitude' => 9.8354],
    ['name' => 'Port of Venice', 'country_code' => 'IT', 'latitude' => 45.4324, 'longitude' => 12.2934],
    // JM - Jamaica
    ['name' => 'Kingston Wharves', 'country_code' => 'JM', 'latitude' => 17.9617, 'longitude' => -76.7922],
    // JO - Jordan
    ['name' => 'Port of Aqaba', 'country_code' => 'JO', 'latitude' => 29.5200, 'longitude' => 35.0098],
    // KE - Kenya
    ['name' => 'Port of Mombasa', 'country_code' => 'KE', 'latitude' => -4.0614, 'longitude' => 39.6676],
    // KH - Cambodia
    ['name' => 'Port of Sihanoukville', 'country_code' => 'KH', 'latitude' => 10.6293, 'longitude' => 103.5173],
    // KI - Kiribati
    ['name' => 'Port of Betio (Tarawa)', 'country_code' => 'KI', 'latitude' => 1.3613, 'longitude' => 172.9302],
    // KM - Comoros
    ['name' => 'Port of Moroni', 'country_code' => 'KM', 'latitude' => -11.7022, 'longitude' => 43.2551],
    // KN - Saint Kitts and Nevis
    ['name' => 'Port Zante (Basseterre)', 'country_code' => 'KN', 'latitude' => 17.3026, 'longitude' => -62.7289],
    // KP - North Korea
    ['name' => 'Port of Nampo', 'country_code' => 'KP', 'latitude' => 38.7271, 'longitude' => 125.3774],
    ['name' => 'Port of Chongjin', 'country_code' => 'KP', 'latitude' => 41.7940, 'longitude' => 129.8126],
    // KW - Kuwait
    ['name' => 'Shuwaikh Port', 'country_code' => 'KW', 'latitude' => 29.3617, 'longitude' => 47.9456],
    ['name' => 'Shuaiba Port', 'country_code' => 'KW', 'latitude' => 29.0552, 'longitude' => 48.1498],
    // KY - Cayman Islands
    ['name' => 'George Town Harbour', 'country_code' => 'KY', 'latitude' => 19.2952, 'longitude' => -81.3760],
    // KZ - Kazakhstan
    ['name' => 'Port of Aktau', 'country_code' => 'KZ', 'latitude' => 43.6583, 'longitude' => 51.1540],
    // LA - Laos (landlocked, skip)
    // LB - Lebanon
    ['name' => 'Port of Beirut', 'country_code' => 'LB', 'latitude' => 33.8981, 'longitude' => 35.5153],
    // LC - Saint Lucia
    ['name' => 'Port Castries', 'country_code' => 'LC', 'latitude' => 14.0101, 'longitude' => -61.0068],
    // LK - Sri Lanka
    ['name' => 'Port of Colombo', 'country_code' => 'LK', 'latitude' => 6.9371, 'longitude' => 79.8434],
    ['name' => 'Port of Hambantota', 'country_code' => 'LK', 'latitude' => 6.1247, 'longitude' => 81.1239],
    // LR - Liberia
    ['name' => 'Port of Monrovia (Freeport)', 'country_code' => 'LR', 'latitude' => 6.3135, 'longitude' => -10.7981],
    // LT - Lithuania
    ['name' => 'Port of Klaipeda', 'country_code' => 'LT', 'latitude' => 55.6971, 'longitude' => 21.1247],
    // LV - Latvia
    ['name' => 'Port of Riga', 'country_code' => 'LV', 'latitude' => 56.9517, 'longitude' => 24.0847],
    // LY - Libya
    ['name' => 'Port of Tripoli', 'country_code' => 'LY', 'latitude' => 32.9063, 'longitude' => 13.1750],
    ['name' => 'Port of Benghazi', 'country_code' => 'LY', 'latitude' => 32.1170, 'longitude' => 20.0669],
    // MA - Morocco
    ['name' => 'Tanger Med Port', 'country_code' => 'MA', 'latitude' => 35.8883, 'longitude' => -5.4990],
    ['name' => 'Port of Casablanca', 'country_code' => 'MA', 'latitude' => 33.5983, 'longitude' => -7.6103],
    // MC - Monaco
    ['name' => 'Port Hercule (Monaco)', 'country_code' => 'MC', 'latitude' => 43.7342, 'longitude' => 7.4241],
    // ME - Montenegro
    ['name' => 'Port of Bar', 'country_code' => 'ME', 'latitude' => 42.0945, 'longitude' => 19.0862],
    // MG - Madagascar
    ['name' => 'Port of Toamasina (Tamatave)', 'country_code' => 'MG', 'latitude' => -18.1546, 'longitude' => 49.4030],
    // MH - Marshall Islands
    ['name' => 'Port of Majuro', 'country_code' => 'MH', 'latitude' => 7.0897, 'longitude' => 171.3803],
    // MM - Myanmar
    ['name' => 'Port of Yangon', 'country_code' => 'MM', 'latitude' => 16.7780, 'longitude' => 96.1641],
    ['name' => 'Port of Thilawa', 'country_code' => 'MM', 'latitude' => 16.6454, 'longitude' => 96.2622],
    // MO - Macau
    ['name' => 'Macau Outer Harbour Terminal', 'country_code' => 'MO', 'latitude' => 22.1927, 'longitude' => 113.5488],
    // MP - Northern Mariana Islands
    ['name' => 'Port of Saipan', 'country_code' => 'MP', 'latitude' => 15.2121, 'longitude' => 145.7312],
    // MR - Mauritania
    ['name' => 'Port of Nouadhibou', 'country_code' => 'MR', 'latitude' => 20.9360, 'longitude' => -17.0392],
    ['name' => 'Port of Nouakchott', 'country_code' => 'MR', 'latitude' => 18.0756, 'longitude' => -16.0476],
    // MT - Malta
    ['name' => 'Malta Freeport (Marsaxlokk)', 'country_code' => 'MT', 'latitude' => 35.8286, 'longitude' => 14.5457],
    ['name' => 'Grand Harbour Valletta', 'country_code' => 'MT', 'latitude' => 35.8976, 'longitude' => 14.5134],
    // MU - Mauritius
    ['name' => 'Port Louis Harbour', 'country_code' => 'MU', 'latitude' => -20.1617, 'longitude' => 57.4968],
    // MV - Maldives
    ['name' => 'Male Commercial Harbour', 'country_code' => 'MV', 'latitude' => 4.1775, 'longitude' => 73.5232],
    // MX - Mexico
    ['name' => 'Port of Manzanillo (Colima)', 'country_code' => 'MX', 'latitude' => 19.0578, 'longitude' => -104.3178],
    ['name' => 'Port of Veracruz', 'country_code' => 'MX', 'latitude' => 19.2015, 'longitude' => -96.1290],
    ['name' => 'Port of Lazaro Cardenas', 'country_code' => 'MX', 'latitude' => 17.9156, 'longitude' => -102.1673],
    // MZ - Mozambique
    ['name' => 'Port of Beira', 'country_code' => 'MZ', 'latitude' => -19.8244, 'longitude' => 34.8407],
    ['name' => 'Port of Maputo', 'country_code' => 'MZ', 'latitude' => -25.9715, 'longitude' => 32.5810],
    // NA - Namibia
    ['name' => 'Port of Walvis Bay', 'country_code' => 'NA', 'latitude' => -22.9571, 'longitude' => 14.5049],
    // NC - New Caledonia
    ['name' => 'Port of Noumea', 'country_code' => 'NC', 'latitude' => -22.2785, 'longitude' => 166.4543],
    // NG - Nigeria
    ['name' => 'Apapa Port (Lagos)', 'country_code' => 'NG', 'latitude' => 6.4417, 'longitude' => 3.3806],
    ['name' => 'Tin Can Island Port (Lagos)', 'country_code' => 'NG', 'latitude' => 6.4427, 'longitude' => 3.3272],
    ['name' => 'Port Harcourt Port', 'country_code' => 'NG', 'latitude' => 4.7717, 'longitude' => 7.0736],
    // NI - Nicaragua
    ['name' => 'Port of Corinto', 'country_code' => 'NI', 'latitude' => 12.4887, 'longitude' => -87.1730],
    // NO - Norway
    ['name' => 'Port of Oslo', 'country_code' => 'NO', 'latitude' => 59.9063, 'longitude' => 10.7449],
    ['name' => 'Port of Bergen', 'country_code' => 'NO', 'latitude' => 60.3943, 'longitude' => 5.3211],
    ['name' => 'Port of Stavanger', 'country_code' => 'NO', 'latitude' => 58.9699, 'longitude' => 5.7330],
    // NR - Nauru
    ['name' => 'Nauru Port', 'country_code' => 'NR', 'latitude' => -0.5307, 'longitude' => 166.9291],
    // NZ - New Zealand
    ['name' => 'Port of Tauranga', 'country_code' => 'NZ', 'latitude' => -37.6635, 'longitude' => 176.1654],
    ['name' => 'Port of Auckland (Ports of Auckland)', 'country_code' => 'NZ', 'latitude' => -36.8435, 'longitude' => 174.7637],
    ['name' => 'Port of Lyttelton (Christchurch)', 'country_code' => 'NZ', 'latitude' => -43.6022, 'longitude' => 172.7225],
    // OM - Oman
    ['name' => 'Port Sultan Qaboos (Muscat)', 'country_code' => 'OM', 'latitude' => 23.6196, 'longitude' => 58.5984],
    ['name' => 'Port of Sohar', 'country_code' => 'OM', 'latitude' => 24.3634, 'longitude' => 56.6379],
    ['name' => 'Port of Salalah', 'country_code' => 'OM', 'latitude' => 16.9413, 'longitude' => 54.0069],
    // PA - Panama
    ['name' => 'Balboa Port (Pacific)', 'country_code' => 'PA', 'latitude' => 8.9575, 'longitude' => -79.5723],
    ['name' => 'Colon Container Terminal (Atlantic)', 'country_code' => 'PA', 'latitude' => 9.3637, 'longitude' => -79.9005],
    // PE - Peru
    ['name' => 'Port of Callao', 'country_code' => 'PE', 'latitude' => -12.0553, 'longitude' => -77.1491],
    // PF - French Polynesia
    ['name' => 'Port of Papeete', 'country_code' => 'PF', 'latitude' => -17.5334, 'longitude' => -149.5679],
    // PG - Papua New Guinea
    ['name' => 'Port of Lae', 'country_code' => 'PG', 'latitude' => -6.7293, 'longitude' => 146.9870],
    ['name' => 'Port of Port Moresby', 'country_code' => 'PG', 'latitude' => -9.4832, 'longitude' => 147.1312],
    // PH - Philippines
    ['name' => 'Manila International Container Terminal', 'country_code' => 'PH', 'latitude' => 14.5983, 'longitude' => 120.9680],
    ['name' => 'Port of Cebu', 'country_code' => 'PH', 'latitude' => 10.2934, 'longitude' => 123.9025],
    ['name' => 'Port of Davao', 'country_code' => 'PH', 'latitude' => 7.0788, 'longitude' => 125.6271],
    // PK - Pakistan
    ['name' => 'Port Qasim', 'country_code' => 'PK', 'latitude' => 24.7869, 'longitude' => 67.3316],
    ['name' => 'Karachi Port', 'country_code' => 'PK', 'latitude' => 24.8463, 'longitude' => 66.9820],
    ['name' => 'Gwadar Port', 'country_code' => 'PK', 'latitude' => 25.1254, 'longitude' => 62.3269],
    // PL - Poland
    ['name' => 'Port of Gdansk', 'country_code' => 'PL', 'latitude' => 54.3928, 'longitude' => 18.6778],
    ['name' => 'Port of Gdynia', 'country_code' => 'PL', 'latitude' => 54.5331, 'longitude' => 18.5445],
    // PR - Puerto Rico
    ['name' => 'Port of San Juan', 'country_code' => 'PR', 'latitude' => 18.4637, 'longitude' => -66.1131],
    // PS - Palestine
    ['name' => 'Port of Gaza', 'country_code' => 'PS', 'latitude' => 31.5074, 'longitude' => 34.4321],
    // PT - Portugal
    ['name' => 'Port of Sines', 'country_code' => 'PT', 'latitude' => 37.9559, 'longitude' => -8.8715],
    ['name' => 'Port of Lisbon', 'country_code' => 'PT', 'latitude' => 38.7050, 'longitude' => -9.1345],
    ['name' => 'Port of Leixoes (Porto)', 'country_code' => 'PT', 'latitude' => 41.1836, 'longitude' => -8.7033],
    // PW - Palau
    ['name' => 'Malakal Harbour (Koror)', 'country_code' => 'PW', 'latitude' => 7.3388, 'longitude' => 134.4611],
    // QA - Qatar
    ['name' => 'Hamad Port', 'country_code' => 'QA', 'latitude' => 24.9520, 'longitude' => 51.5632],
    ['name' => 'Port of Doha', 'country_code' => 'QA', 'latitude' => 25.2948, 'longitude' => 51.5395],
    // RO - Romania
    ['name' => 'Port of Constanta', 'country_code' => 'RO', 'latitude' => 44.1738, 'longitude' => 28.6618],
    // RS - Serbia (Danube river port)
    ['name' => 'Port of Belgrade', 'country_code' => 'RS', 'latitude' => 44.8038, 'longitude' => 20.4657],
    // RU - Russia
    ['name' => 'Port of St. Petersburg', 'country_code' => 'RU', 'latitude' => 59.8880, 'longitude' => 30.2363],
    ['name' => 'Port of Novorossiysk', 'country_code' => 'RU', 'latitude' => 44.7189, 'longitude' => 37.7689],
    ['name' => 'Port of Vladivostok', 'country_code' => 'RU', 'latitude' => 43.1079, 'longitude' => 131.8794],
    ['name' => 'Port of Nakhodka', 'country_code' => 'RU', 'latitude' => 42.8274, 'longitude' => 132.8717],
    // SB - Solomon Islands
    ['name' => 'Port of Honiara', 'country_code' => 'SB', 'latitude' => -9.4328, 'longitude' => 159.9569],
    // SC - Seychelles
    ['name' => 'Port Victoria', 'country_code' => 'SC', 'latitude' => -4.6191, 'longitude' => 55.4502],
    // SD - Sudan
    ['name' => 'Port Sudan', 'country_code' => 'SD', 'latitude' => 19.6137, 'longitude' => 37.2166],
    // SE - Sweden
    ['name' => 'Port of Gothenburg', 'country_code' => 'SE', 'latitude' => 57.7092, 'longitude' => 11.9465],
    ['name' => 'Port of Stockholm', 'country_code' => 'SE', 'latitude' => 59.3170, 'longitude' => 18.0793],
    // SI - Slovenia
    ['name' => 'Port of Koper', 'country_code' => 'SI', 'latitude' => 45.5469, 'longitude' => 13.7269],
    // SL - Sierra Leone
    ['name' => 'Port of Freetown', 'country_code' => 'SL', 'latitude' => 8.4869, 'longitude' => -13.2341],
    // SN - Senegal
    ['name' => 'Port of Dakar', 'country_code' => 'SN', 'latitude' => 14.6883, 'longitude' => -17.4232],
    // SO - Somalia
    ['name' => 'Port of Mogadishu', 'country_code' => 'SO', 'latitude' => 2.0461, 'longitude' => 45.3422],
    ['name' => 'Port of Berbera', 'country_code' => 'SO', 'latitude' => 10.4403, 'longitude' => 45.0200],
    // SR - Suriname
    ['name' => 'Port of Paramaribo', 'country_code' => 'SR', 'latitude' => 5.8456, 'longitude' => -55.1672],
    // ST - Sao Tome and Principe
    ['name' => 'Port of Sao Tome', 'country_code' => 'ST', 'latitude' => 0.3393, 'longitude' => 6.7272],
    // SV - El Salvador
    ['name' => 'Port of Acajutla', 'country_code' => 'SV', 'latitude' => 13.5926, 'longitude' => -89.8282],
    // SX - Sint Maarten
    ['name' => 'Philipsburg Harbour', 'country_code' => 'SX', 'latitude' => 18.0179, 'longitude' => -63.0388],
    // SY - Syria
    ['name' => 'Port of Latakia', 'country_code' => 'SY', 'latitude' => 35.5186, 'longitude' => 35.7785],
    ['name' => 'Port of Tartus', 'country_code' => 'SY', 'latitude' => 34.8923, 'longitude' => 35.8869],
    // TC - Turks and Caicos Islands
    ['name' => 'Cockburn Town Harbour', 'country_code' => 'TC', 'latitude' => 21.4629, 'longitude' => -71.1408],
    // TG - Togo
    ['name' => 'Port of Lome', 'country_code' => 'TG', 'latitude' => 6.1308, 'longitude' => 1.2668],
    // TH - Thailand
    ['name' => 'Laem Chabang Port', 'country_code' => 'TH', 'latitude' => 13.0835, 'longitude' => 100.8897],
    ['name' => 'Port of Bangkok (Klong Toey)', 'country_code' => 'TH', 'latitude' => 13.7051, 'longitude' => 100.5703],
    ['name' => 'Port of Map Ta Phut', 'country_code' => 'TH', 'latitude' => 12.6741, 'longitude' => 101.1449],
    // TL - Timor-Leste
    ['name' => 'Port of Dili', 'country_code' => 'TL', 'latitude' => -8.5569, 'longitude' => 125.5788],
    // TM - Turkmenistan
    ['name' => 'Port of Turkmenbashi', 'country_code' => 'TM', 'latitude' => 40.0174, 'longitude' => 52.9740],
    // TN - Tunisia
    ['name' => 'Port of Rades (Tunis)', 'country_code' => 'TN', 'latitude' => 36.8380, 'longitude' => 10.2789],
    ['name' => 'Port of Sfax', 'country_code' => 'TN', 'latitude' => 34.7300, 'longitude' => 10.7604],
    // TO - Tonga
    ['name' => 'Port of Nukualofa', 'country_code' => 'TO', 'latitude' => -21.1390, 'longitude' => -175.2141],
    // TR - Turkey
    ['name' => 'Port of Istanbul (Ambarli)', 'country_code' => 'TR', 'latitude' => 40.9631, 'longitude' => 28.6834],
    ['name' => 'Mersin International Port', 'country_code' => 'TR', 'latitude' => 36.8126, 'longitude' => 34.6400],
    ['name' => 'Port of Izmir (Alsancak)', 'country_code' => 'TR', 'latitude' => 38.4289, 'longitude' => 27.1370],
    // TT - Trinidad and Tobago
    ['name' => 'Port of Port of Spain', 'country_code' => 'TT', 'latitude' => 10.6449, 'longitude' => -61.5089],
    // TV - Tuvalu
    ['name' => 'Funafuti Harbour', 'country_code' => 'TV', 'latitude' => -8.5211, 'longitude' => 179.1985],
    // TW - Taiwan
    ['name' => 'Port of Kaohsiung', 'country_code' => 'TW', 'latitude' => 22.6078, 'longitude' => 120.2772],
    ['name' => 'Port of Keelung', 'country_code' => 'TW', 'latitude' => 25.1282, 'longitude' => 121.7411],
    // TZ - Tanzania
    ['name' => 'Port of Dar es Salaam', 'country_code' => 'TZ', 'latitude' => -6.8120, 'longitude' => 39.2940],
    ['name' => 'Port of Zanzibar', 'country_code' => 'TZ', 'latitude' => -6.1657, 'longitude' => 39.1943],
    // UA - Ukraine
    ['name' => 'Port of Odessa', 'country_code' => 'UA', 'latitude' => 46.4869, 'longitude' => 30.7462],
    ['name' => 'Port of Mariupol', 'country_code' => 'UA', 'latitude' => 47.0965, 'longitude' => 37.5478],
    // UY - Uruguay
    ['name' => 'Port of Montevideo', 'country_code' => 'UY', 'latitude' => -34.9057, 'longitude' => -56.2064],
    // VC - Saint Vincent and the Grenadines
    ['name' => 'Kingstown Harbour', 'country_code' => 'VC', 'latitude' => 13.1574, 'longitude' => -61.2234],
    // VE - Venezuela
    ['name' => 'Puerto Cabello', 'country_code' => 'VE', 'latitude' => 10.4773, 'longitude' => -68.0125],
    ['name' => 'Port of La Guaira', 'country_code' => 'VE', 'latitude' => 10.6041, 'longitude' => -66.9283],
    // VG - British Virgin Islands
    ['name' => 'Road Town Harbour', 'country_code' => 'VG', 'latitude' => 18.4264, 'longitude' => -64.6215],
    // VI - US Virgin Islands
    ['name' => 'Port of Charlotte Amalie', 'country_code' => 'VI', 'latitude' => 18.3430, 'longitude' => -64.9395],
    // VN - Vietnam
    ['name' => 'Cat Lai Terminal (Ho Chi Minh City)', 'country_code' => 'VN', 'latitude' => 10.7534, 'longitude' => 106.7594],
    ['name' => 'Hai Phong Port', 'country_code' => 'VN', 'latitude' => 20.8607, 'longitude' => 106.6867],
    ['name' => 'Cai Mep Terminal', 'country_code' => 'VN', 'latitude' => 10.5396, 'longitude' => 107.0175],
    ['name' => 'Da Nang Port', 'country_code' => 'VN', 'latitude' => 16.0906, 'longitude' => 108.2267],
    // VU - Vanuatu
    ['name' => 'Port Vila Harbour', 'country_code' => 'VU', 'latitude' => -17.7432, 'longitude' => 168.3040],
    // WS - Samoa
    ['name' => 'Port of Apia', 'country_code' => 'WS', 'latitude' => -13.8376, 'longitude' => -171.7709],
    // YE - Yemen
    ['name' => 'Port of Aden', 'country_code' => 'YE', 'latitude' => 12.7843, 'longitude' => 44.9956],
    ['name' => 'Port of Hudaydah', 'country_code' => 'YE', 'latitude' => 14.8022, 'longitude' => 42.9546],
    // YT - Mayotte
    ['name' => 'Port of Longoni (Mayotte)', 'country_code' => 'YT', 'latitude' => -12.7667, 'longitude' => 45.2556],
];

$count = 0;
foreach ($ports as $p) {
    Port::create($p);
    $count++;
}

echo "Added $count more ports!\n";
echo "Total ports in DB: " . Port::count() . "\n";

$byCo = Port::groupBy('country_code')->selectRaw('country_code, count(*) as cnt')->orderBy('country_code')->get();
foreach ($byCo as $r) {
    echo "  {$r->country_code}: {$r->cnt}\n";
}
