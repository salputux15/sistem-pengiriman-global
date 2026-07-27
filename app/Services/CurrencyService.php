<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;

class CurrencyService
{
    public function getExchangeRates($base = "USD")
    {
        $apiKey = env("EXCHANGE_RATE_API_KEY", "496edeee3176686e665a02be");
        $response = Http::get("https://v6.exchangerate-api.com/v6/{$apiKey}/latest/{$base}");
        return $response->json();
    }
}
