<?php

$controllersDir = __DIR__ . '/app/Http/Controllers/Api';
if (!is_dir($controllersDir)) {
    mkdir($controllersDir, 0755, true);
}

$controllers = [
    'CountryController' => '
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        return response()->json(Country::all());
    }
}
',
    'RiskController' => '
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
        
        $weather = $weatherService->getCurrentWeather(0, 0); // Need actual lat/long in production
        $inflation = $economicService->getIndicator($code, "FP.CPI.TOTL.ZG");
        $newsData = $newsService->getNews($country->name . " economy");
        
        $sentimentEngine = new SentimentEngine();
        $newsSentiment = [];
        if(isset($newsData["articles"])) {
            foreach($newsData["articles"] as $article) {
                $newsSentiment[] = $sentimentEngine->analyze($article["title"] . " " . $article["description"]);
            }
        }
        
        $riskEngine = new RiskScoringEngine();
        $riskScore = $riskEngine->calculateRisk($weather, $inflation, [], $newsSentiment);
        
        return response()->json([
            "country" => $country,
            "risk" => $riskScore,
            "weather" => $weather,
            "inflation" => $inflation,
            "news" => $newsData["articles"] ?? []
        ]);
    }
}
',
    'PortController' => '
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\PortService;
use Illuminate\Http\Request;

class PortController extends Controller
{
    public function index(Request $request)
    {
        $service = new PortService();
        return response()->json($service->getPorts($request->get("country_code")));
    }
}
',
    'NewsController' => '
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
',
    'CurrencyController' => '
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CurrencyService;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function index(Request $request)
    {
        $base = $request->get("base", "USD");
        $service = new CurrencyService();
        return response()->json($service->getExchangeRates($base));
    }
}
'
];

foreach ($controllers as $name => $content) {
    file_put_contents("$controllersDir/{$name}.php", "<?php\n" . $content);
    echo "Created {$name}.php\n";
}

$apiRoutes = '
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CountryController;
use App\Http\Controllers\Api\RiskController;
use App\Http\Controllers\Api\PortController;
use App\Http\Controllers\Api\NewsController;
use App\Http\Controllers\Api\CurrencyController;

Route::get("/user", function (Request $request) {
    return $request->user();
})->middleware("auth:sanctum");

Route::get("/countries", [CountryController::class, "index"]);
Route::get("/risk/{code}", [RiskController::class, "show"]);
Route::get("/ports", [PortController::class, "index"]);
Route::get("/news", [NewsController::class, "index"]);
Route::get("/currency", [CurrencyController::class, "index"]);
';

file_put_contents(__DIR__ . '/routes/api.php', ltrim($apiRoutes));
echo "Updated routes/api.php\n";
