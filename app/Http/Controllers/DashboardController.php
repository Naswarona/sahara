<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Logistic;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'totalDonations'   => Donation::count(),
            'totalLogistics'   => Logistic::count(),
            'criticalLogistics'=> Logistic::where('status', 'kritis')->count(),
        ]);
    }
}
