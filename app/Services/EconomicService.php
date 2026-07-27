<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class EconomicService
{
    // World Bank API
    public function getIndicator($countryCode, $indicatorCode)
    {
        // Use mrv=3 (most recent values) instead of mrnev which can return empty for some countries
        $response = Http::timeout(10)->get("http://api.worldbank.org/v2/country/{$countryCode}/indicator/{$indicatorCode}", [
            "format" => "json",
            "per_page" => 3,
            "mrv" => 3
        ]);

        return $response->json();
    }
}
