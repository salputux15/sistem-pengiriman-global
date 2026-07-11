<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Data Pelabuhan Dunia (World Port Index Dataset)
        $ports = [
            [
                'id' => 1,
                'name' => 'Tanjung Priok',
                'code' => 'IDTPP',
                'country' => 'Indonesia',
                'lat' => -6.0989,
                'lng' => 106.8910,
                'status' => 'Smooth',
                'continent' => 'Asia'
            ],
            [
                'id' => 2,
                'name' => 'Port of Rotterdam',
                'code' => 'NLRTM',
                'country' => 'Netherlands',
                'lat' => 51.9489,
                'lng' => 4.1408,
                'status' => 'Congested',
                'continent' => 'Europe'
            ],
            [
                'id' => 3,
                'name' => 'Port of Shanghai',
                'code' => 'CNSHA',
                'country' => 'China',
                'lat' => 30.6247,
                'lng' => 122.0644,
                'status' => 'Smooth',
                'continent' => 'Asia'
            ],
            [
                'id' => 4,
                'name' => 'Port of Sydney',
                'code' => 'AUSYD',
                'country' => 'Australia',
                'lat' => -33.8688,
                'lng' => 151.2093,
                'status' => 'Smooth',
                'continent' => 'Oceania'
            ],
            [
                'id' => 5,
                'name' => 'Port of Hamburg',
                'code' => 'DEHAM',
                'country' => 'Germany',
                'lat' => 53.5422,
                'lng' => 9.9701,
                'status' => 'Critical',
                'continent' => 'Europe'
            ],
            [
                'id' => 6,
                'name' => 'Port of Los Angeles',
                'code' => 'USLAX',
                'country' => 'United States',
                'lat' => 33.7292,
                'lng' => -118.2620,
                'status' => 'Congested',
                'continent' => 'North America'
            ]
        ];

        // 2. Data Negara (World Bank & REST Countries & Exchange Rate & Weather)
        $countries = [
            'Indonesia' => [
                'name' => 'Indonesia',
                'code' => 'ID',
                'gdp' => '1,319 Billion USD',
                'inflation' => '2.8%',
                'population' => '277.5 Million',
                'currency' => 'IDR',
                'exchange_rate' => '16,250.00 IDR/USD',
                'rate_val' => 16250.0,
                'language' => 'Indonesian',
                'region' => 'Asia',
                'weather' => [
                    'temp' => 29,
                    'rain' => 12,
                    'wind' => 8,
                    'storm' => 'Low'
                ],
                'sentiment' => [
                    'positive' => 65,
                    'neutral' => 20,
                    'negative' => 15
                ]
            ],
            'Germany' => [
                'name' => 'Germany',
                'code' => 'DE',
                'gdp' => '4,456 Billion USD',
                'inflation' => '2.2%',
                'population' => '84.1 Million',
                'currency' => 'EUR',
                'exchange_rate' => '0.92 EUR/USD',
                'rate_val' => 0.92,
                'language' => 'German',
                'region' => 'Europe',
                'weather' => [
                    'temp' => 18,
                    'rain' => 45,
                    'wind' => 22,
                    'storm' => 'Medium'
                ],
                'sentiment' => [
                    'positive' => 50,
                    'neutral' => 35,
                    'negative' => 15
                ]
            ],
            'China' => [
                'name' => 'China',
                'code' => 'CN',
                'gdp' => '17,963 Billion USD',
                'inflation' => '0.7%',
                'population' => '1,412 Million',
                'currency' => 'CNY',
                'exchange_rate' => '7.28 CNY/USD',
                'rate_val' => 7.28,
                'language' => 'Mandarin',
                'region' => 'Asia',
                'weather' => [
                    'temp' => 26,
                    'rain' => 85,
                    'wind' => 45,
                    'storm' => 'High'
                ],
                'sentiment' => [
                    'positive' => 40,
                    'neutral' => 30,
                    'negative' => 30
                ]
            ],
            'Australia' => [
                'name' => 'Australia',
                'code' => 'AU',
                'gdp' => '1,675 Billion USD',
                'inflation' => '3.6%',
                'population' => '26.0 Million',
                'currency' => 'AUD',
                'exchange_rate' => '1.51 AUD/USD',
                'rate_val' => 1.51,
                'language' => 'English',
                'region' => 'Oceania',
                'weather' => [
                    'temp' => 15,
                    'rain' => 5,
                    'wind' => 15,
                    'storm' => 'Low'
                ],
                'sentiment' => [
                    'positive' => 70,
                    'neutral' => 20,
                    'negative' => 10
                ]
            ],
            'United States' => [
                'name' => 'United States',
                'code' => 'US',
                'gdp' => '25,462 Billion USD',
                'inflation' => '3.1%',
                'population' => '333.2 Million',
                'currency' => 'USD',
                'exchange_rate' => '1.00 USD/USD',
                'rate_val' => 1.0,
                'language' => 'English',
                'region' => 'North America',
                'weather' => [
                    'temp' => 22,
                    'rain' => 20,
                    'wind' => 10,
                    'storm' => 'Low'
                ],
                'sentiment' => [
                    'positive' => 55,
                    'neutral' => 30,
                    'negative' => 15
                ]
            ],
            'Netherlands' => [
                'name' => 'Netherlands',
                'code' => 'NL',
                'gdp' => '1,009 Billion USD',
                'inflation' => '2.6%',
                'population' => '17.7 Million',
                'currency' => 'EUR',
                'exchange_rate' => '0.92 EUR/USD',
                'rate_val' => 0.92,
                'language' => 'Dutch',
                'region' => 'Europe',
                'weather' => [
                    'temp' => 17,
                    'rain' => 35,
                    'wind' => 18,
                    'storm' => 'Medium'
                ],
                'sentiment' => [
                    'positive' => 60,
                    'neutral' => 25,
                    'negative' => 15
                ]
            ]
        ];

        // 3. Data Pengiriman Kargo (Cargo Shipments)
        $shipments = [
            [
                'id' => 'CRG-9021',
                'origin' => 'Port of Shanghai (CN)',
                'origin_country' => 'China',
                'dest' => 'Tanjung Priok (ID)',
                'dest_country' => 'Indonesia',
                'origin_lat' => 30.6247,
                'origin_lng' => 122.0644,
                'dest_lat' => -6.0989,
                'dest_lng' => 106.8910,
                'mode' => 'Sea',
                'eta' => '2026-07-16',
                'status' => 'In-Transit',
                'risk_level' => 'Medium Risk',
                'risk_score' => 45,
                'doc_status' => 'Complete',
                'docs' => [
                    'bol' => true,      // Bill of Lading / Konosemen
                    'coo' => true,      // Certificate of Origin / Sertifikat Asal
                    'pl' => true,       // Packing List
                    'ci' => true,       // Commercial Invoice
                    'cd' => true        // Customs Declaration
                ],
                'sparkline' => [20, 21, 20, 22, 21, 23, 22, 22, 23, 24, 23, 24]
            ],
            [
                'id' => 'CRG-8712',
                'origin' => 'Port of Rotterdam (NL)',
                'origin_country' => 'Netherlands',
                'dest' => 'Port of Shanghai (CN)',
                'dest_country' => 'China',
                'origin_lat' => 51.9489,
                'origin_lng' => 4.1408,
                'dest_lat' => 30.6247,
                'dest_lng' => 122.0644,
                'mode' => 'Sea',
                'eta' => '2026-07-28',
                'status' => 'Port Congestion',
                'risk_level' => 'High Risk',
                'risk_score' => 75,
                'doc_status' => 'Pending Verification',
                'docs' => [
                    'bol' => true,
                    'coo' => true,
                    'pl' => false,
                    'ci' => true,
                    'cd' => false
                ],
                'sparkline' => [5, 6, 8, 12, 15, 18, 17, 16, 17, 19, 21, 20]
            ],
            [
                'id' => 'CRG-3341',
                'origin' => 'Port of Sydney (AU)',
                'origin_country' => 'Australia',
                'dest' => 'Tanjung Priok (ID)',
                'dest_country' => 'Indonesia',
                'origin_lat' => -33.8688,
                'origin_lng' => 151.2093,
                'dest_lat' => -6.0989,
                'dest_lng' => 106.8910,
                'mode' => 'Sea',
                'eta' => '2026-07-14',
                'status' => 'Customs Cleared',
                'risk_level' => 'Low Risk',
                'risk_score' => 15,
                'doc_status' => 'Complete',
                'docs' => [
                    'bol' => true,
                    'coo' => true,
                    'pl' => true,
                    'ci' => true,
                    'cd' => true
                ],
                'sparkline' => [18, 18, 19, 18, 18, 17, 18, 18, 19, 18, 18, 18]
            ],
            [
                'id' => 'CRG-5512',
                'origin' => 'Port of Hamburg (DE)',
                'origin_country' => 'Germany',
                'dest' => 'Port of Los Angeles (US)',
                'dest_country' => 'United States',
                'origin_lat' => 53.5422,
                'origin_lng' => 9.9701,
                'dest_lat' => 33.7292,
                'dest_lng' => -118.2620,
                'mode' => 'Sea',
                'eta' => '2026-07-22',
                'status' => 'Demurrage Risk',
                'risk_level' => 'High Risk',
                'risk_score' => 68,
                'doc_status' => 'Missing Document',
                'docs' => [
                    'bol' => true,
                    'coo' => false,
                    'pl' => true,
                    'ci' => false,
                    'cd' => false
                ],
                'sparkline' => [4, 4, 3, 5, 8, 9, 12, 10, 11, 14, 15, 16]
            ],
            [
                'id' => 'CRG-2209',
                'origin' => 'Tanjung Priok (ID)',
                'origin_country' => 'Indonesia',
                'dest' => 'Port of Sydney (AU)',
                'dest_country' => 'Australia',
                'origin_lat' => -6.0989,
                'origin_lng' => 106.8910,
                'dest_lat' => -33.8688,
                'dest_lng' => 151.2093,
                'mode' => 'Air',
                'eta' => '2026-07-12',
                'status' => 'In-Transit',
                'risk_level' => 'Low Risk',
                'risk_score' => 18,
                'doc_status' => 'Complete',
                'docs' => [
                    'bol' => true,
                    'coo' => true,
                    'pl' => true,
                    'ci' => true,
                    'cd' => true
                ],
                'sparkline' => [22, 22, 23, 23, 22, 22, 22, 22, 23, 23, 22, 22]
            ]
        ];

        // 4. Data Berita Rantai Pasok (Supply Chain & Economy News)
        $news = [
            [
                'id' => 1,
                'title' => 'Inflasi Meningkat di China Mengganggu Biaya Ekspor Logistik Global',
                'country' => 'China',
                'category' => 'Economy',
                'snippet' => 'Laporan ekonomi terbaru menunjukkan tingkat inflasi China mengalami peningkatan kecil namun berdampak pada kenaikan biaya bahan mentah ekspor. Hal ini memicu penyesuaian biaya sewa kontainer di pelabuhan Shanghai.',
                'date' => '2026-07-10'
            ],
            [
                'id' => 2,
                'title' => 'Kemacetan Pelabuhan Hamburg Mulai Mereda Pasca Negosiasi Serikat Pekerja',
                'country' => 'Germany',
                'category' => 'Logistics',
                'snippet' => 'Operasional di Port of Hamburg berangsur pulih menyusul tercapainya kesepakatan upah baru. Kemacetan kontainer (port congestion) diperkirakan akan selesai dalam waktu satu minggu ke depan.',
                'date' => '2026-07-11'
            ],
            [
                'id' => 3,
                'title' => 'Ekspor Komoditas Batubara Indonesia Stabil di Tengah Fluktuasi Nilai Tukar Rupiah',
                'country' => 'Indonesia',
                'category' => 'Trade',
                'snippet' => 'Rupiah yang bergerak dinamis terhadap USD tidak mempengaruhi performa ekspor pelabuhan Tanjung Priok. Hubungan dagang dengan mitra Asia Tenggara tetap berjalan lancar.',
                'date' => '2026-07-09'
            ],
            [
                'id' => 4,
                'title' => 'Badai Ekstrem Mendekati Pesisir Timur Australia, Pengiriman Laut Dihentikan Sementara',
                'country' => 'Australia',
                'category' => 'Shipping',
                'snippet' => 'Otoritas pelabuhan Sydney merilis peringatan badai kategori 3 di sepanjang pantai timur. Beberapa kapal kargo dialihkan atau diminta untuk menunda keberangkatan demi keselamatan kargo.',
                'date' => '2026-07-11'
            ],
            [
                'id' => 5,
                'title' => 'Kenaikan Suku Bunga Federal Reserve AS Mendorong Penguatan Kurs Global',
                'country' => 'United States',
                'category' => 'Economy',
                'snippet' => 'Penguatan indeks Dollar Amerika (USD) memberikan tekanan pada mata uang mitra dagang Eropa dan Asia. Eksportir lokal menikmati keuntungan margin yang lebih baik sementara importir bersiap menghadapi inflasi biaya.',
                'date' => '2026-07-08'
            ]
        ];

        return view('dashboard', compact('ports', 'countries', 'shipments', 'news'));
    }
}
