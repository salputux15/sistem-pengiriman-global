<?php

namespace App\Engines;

class RiskScoringEngine
{
    public function calculateRisk($weatherData, $inflationData, $exchangeRateData, $newsSentimentData)
    {
        // Dummy simple scoring algorithm for the demonstration
        // Weather Risk: e.g. 30% weight
        $weatherRisk = 0;
        if(isset($weatherData["current_weather"])) {
            $windspeed = $weatherData["current_weather"]["windspeed"] ?? 0;
            // if windspeed > 20, higher risk
            $weatherRisk = min(100, $windspeed * 2);
        }
        
        // Inflation Risk: e.g. 20% weight
        $inflationRisk = 0;
        if(isset($inflationData[1][0]["value"])) {
            $inflation = $inflationData[1][0]["value"];
            $inflationRisk = min(100, max(0, $inflation * 5)); // Just a demo formula
        }
        
        // Exchange Rate Risk: e.g. 10% weight
        $exchangeRisk = 10; // dummy base risk
        
        // News Risk: e.g. 40% weight
        $newsRisk = 0;
        if($newsSentimentData && count($newsSentimentData) > 0) {
            // average score
            $avgScore = array_sum(array_column($newsSentimentData, "score")) / count($newsSentimentData);
            // if average is negative, risk is higher
            $newsRisk = max(0, min(100, (1 - $avgScore) * 50)); 
        }
        
        $totalRisk = ($weatherRisk * 0.3) + ($inflationRisk * 0.2) + ($exchangeRisk * 0.1) + ($newsRisk * 0.4);
        
        return [
            "weather_risk" => $weatherRisk,
            "inflation_risk" => $inflationRisk,
            "exchange_rate_risk" => $exchangeRisk,
            "news_risk" => $newsRisk,
            "total_risk" => $totalRisk
        ];
    }
}
