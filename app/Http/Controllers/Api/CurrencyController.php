<?php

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
