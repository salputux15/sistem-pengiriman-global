<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class NewsService
{
    public function getNews($query)
    {
        // GNews API requires a key. Use env('GNEWS_API_KEY')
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
