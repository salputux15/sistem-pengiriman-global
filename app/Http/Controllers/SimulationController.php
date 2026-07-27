<?php

namespace App\Http\Controllers;

use App\Models\Port;
use Illuminate\Http\Request;

class SimulationController extends Controller
{
    public function index()
    {
        $ports = Port::orderBy('name')->get();
        return view('simulation', compact('ports'));
    }
}
