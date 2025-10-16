<?php

namespace App\Http\Controllers\Supplier\Dashboard;

use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\Foundation\Application;

class DashboardController extends Controller
{
    public function dashboard(): Factory|View|Application
    {
        return view('supplier.dashboard.index');
    }
}
