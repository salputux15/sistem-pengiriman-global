<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Country;
use App\Services\WeatherService;
use App\Services\EconomicService;
use App\Services\NewsService;
use App\Engines\RiskScoringEngine;
use App\Engines\SentimentEngine;

class RiskController extends Controller
{
    public function show($code)
    {
        $country = Country::where("code", $code)->firstOrFail();

        $weatherService = new WeatherService();
        $economicService = new EconomicService();
        $newsService = new NewsService();

        // Fetch all external data with individual try-catch so one failure doesn't kill all
        $weather = null;
        try { $weather = $weatherService->getCurrentWeather($country->latitude ?? 0, $country->longitude ?? 0); } catch (\Exception $e) {}

        $inflation = null;
        try { $inflation = $economicService->getIndicator($code, "FP.CPI.TOTL.ZG"); } catch (\Exception $e) {}

        $gdp = null;
        try { $gdp = $economicService->getIndicator($code, "NY.GDP.MKTP.CD"); } catch (\Exception $e) {}

        $newsData = [];
        try { $newsData = $newsService->getNews($country->name . " economy"); } catch (\Exception $e) {}

        $sentimentEngine = new SentimentEngine();
        $newsSentiment = [];
        if (isset($newsData["articles"])) {
            foreach ($newsData["articles"] as &$article) {
                $sentiment = $sentimentEngine->analyze(($article["title"] ?? "") . " " . ($article["description"] ?? ""));
                $newsSentiment[] = $sentiment;
                $article["sentiment_analysis"] = ["sentiment" => $sentiment];
            }
        }

        $riskEngine = new RiskScoringEngine();
        $riskScore = $riskEngine->calculateRisk($weather ?? [], $inflation ?? [], [], $newsSentiment);

        return response()->json([
            "country"   => $country,
            "risk"      => $riskScore,
            "weather"   => $weather,
            "inflation" => $inflation,
            "gdp"       => $gdp,
            "news"      => $newsData["articles"] ?? [],
        ]);
    }
}
