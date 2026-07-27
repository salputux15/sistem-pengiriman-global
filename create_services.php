<?php

$servicesDir = __DIR__ . '/app/Services';
if (!is_dir($servicesDir)) {
    mkdir($servicesDir, 0755, true);
}

$services = [
    'WeatherService' => '
namespace App\Services;

use Illuminate\Support\Facades\Http;

class WeatherService
{
    public function getCurrentWeather($latitude, $longitude)
    {
        $response = Http::get("https://api.open-meteo.com/v1/forecast", [
            "latitude" => $latitude,
            "longitude" => $longitude,
            "current_weather" => true
        ]);
        
        return $response->json();
    }
}
',
    'EconomicService' => '
namespace App\Services;

use Illuminate\Support\Facades\Http;

class EconomicService
{
    // World Bank API
    public function getIndicator($countryCode, $indicatorCode)
    {
        // Example for GDP: NY.GDP.MKTP.CD
        // Example for Inflation: FP.CPI.TOTL.ZG
        $response = Http::get("http://api.worldbank.org/v2/country/{$countryCode}/indicator/{$indicatorCode}", [
            "format" => "json",
            "per_page" => 1,
            "mrnev" => 1 // Most recent non-empty value
        ]);
        
        return $response->json();
    }
}
',
    'CountryService' => '
namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Country;

class CountryService
{
    public function fetchAndStoreCountries()
    {
        $response = Http::get("https://restcountries.com/v3.1/all");
        $data = $response->json();
        
        foreach($data as $c) {
            if(isset($c["cca2"]) && isset($c["name"]["common"])) {
                Country::updateOrCreate(
                    ["code" => $c["cca2"]],
                    [
                        "name" => $c["name"]["common"],
                        "population" => $c["population"] ?? null,
                        "region" => $c["region"] ?? null,
                        // Simplification for arrays:
                        "currency" => isset($c["currencies"]) ? array_keys($c["currencies"])[0] : null,
                        "language" => isset($c["languages"]) ? array_values($c["languages"])[0] : null,
                    ]
                );
            }
        }
    }
}
',
    'CurrencyService' => '
namespace App\Services;

use Illuminate\Support\Facades\Http;

class CurrencyService
{
    public function getExchangeRates($base = "USD")
    {
        // Using open.er-api.com for free no-key access if possible, or require key in env
        $response = Http::get("https://open.er-api.com/v6/latest/{$base}");
        return $response->json();
    }
}
',
    'NewsService' => '
namespace App\Services;

use Illuminate\Support\Facades\Http;

class NewsService
{
    public function getNews($query)
    {
        // GNews API requires a key. Use env(\'GNEWS_API_KEY\')
        $apiKey = env("GNEWS_API_KEY", "demo"); // Fallback to demo or empty
        $response = Http::get("https://gnews.io/api/v4/search", [
            "q" => $query,
            "apikey" => $apiKey,
            "lang" => "en",
            "max" => 10
        ]);
        return $response->json();
    }
}
',
    'PortService' => '
namespace App\Services;

class PortService
{
    public function getPorts($countryCode = null)
    {
        // For simplicity, we could fetch from a free dataset JSON
        // Or if we seeded the ports table, we just return from DB
        $query = \App\Models\Port::query();
        if ($countryCode) {
            $query->where("country_code", $countryCode);
        }
        return $query->get();
    }
}
'
];

foreach ($services as $name => $content) {
    file_put_contents("$servicesDir/{$name}.php", "<?php\n" . $content);
    echo "Created {$name}.php\n";
}
echo "Done\n";
