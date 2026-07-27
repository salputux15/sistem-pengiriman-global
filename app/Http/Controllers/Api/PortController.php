<?php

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
