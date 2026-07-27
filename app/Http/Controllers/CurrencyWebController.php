<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CurrencyWebController extends Controller
{
    public function index()
    {
        return view('currency-compare');
    }
}
