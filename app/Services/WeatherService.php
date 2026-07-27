<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WeatherService
{
    public function getCurrentWeather($latitude, $longitude)
    {
        $response = Http::timeout(10)->get("https://api.open-meteo.com/v1/forecast", [
            "latitude"        => $latitude,
            "longitude"       => $longitude,
            "current_weather" => true,
        ]);

        return $response->json();
    }
}
