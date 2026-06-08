<?php

namespace App\Http\Controllers\Retail;

use App\Http\Controllers\Controller;

class RetailDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:Tab-Retail&Commercial');
    }

    public function index()
    {
        return view('retail.dashboard');
    }
}
