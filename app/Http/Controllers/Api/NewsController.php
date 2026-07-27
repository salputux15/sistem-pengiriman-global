<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\NewsService;
use App\Engines\SentimentEngine;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->get("q", "logistics trade shipping economy");
        $service = new NewsService();
        $data = $service->getNews($query);
        
        $sentimentEngine = new SentimentEngine();
        $articles = [];
        
        if (isset($data["articles"])) {
            foreach ($data["articles"] as $article) {
                $sentiment = $sentimentEngine->analyze($article["title"] . " " . $article["description"]);
                $article["sentiment_analysis"] = $sentiment;
                $articles[] = $article;
            }
        }
        
        return response()->json(["articles" => $articles]);
    }
}
