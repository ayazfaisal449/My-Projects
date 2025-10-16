<?php

namespace App\Http\Controllers\Agent\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\PlacementPricing;

class DashboardController extends Controller
{
    public function dashboard(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        return view('agent.dashboard.index');
    }

    public function placementPricing(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        $placementPricings = PlacementPricing::all();
        return view('agent.dashboard.placement_pricing', compact('placementPricings'));
    }
}
