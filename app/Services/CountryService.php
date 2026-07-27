<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Country;

class CountryService
{
    public function fetchAndStoreCountries()
    {
        $response = Http::withoutVerifying()->get("https://restcountries.com/v3.1/all");
        $data = $response->json();
        
        if (is_array($data)) {
            foreach($data as $c) {
                if(isset($c["cca2"]) && isset($c["name"]["common"])) {
                    Country::updateOrCreate(
                        ["code" => $c["cca2"]],
                        [
                            "name" => $c["name"]["common"],
                            "population" => $c["population"] ?? null,
                            "region" => $c["region"] ?? null,
                            "currency" => isset($c["currencies"]) ? array_keys($c["currencies"])[0] : null,
                            "language" => isset($c["languages"]) ? array_values($c["languages"])[0] : null,
                        ]
                    );
                }
            }
        }
    }
}
