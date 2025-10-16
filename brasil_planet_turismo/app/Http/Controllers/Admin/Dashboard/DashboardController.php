<?php

namespace App\Http\Controllers\Admin\Dashboard;

use App\Models\Holiday;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function dashboard()
    {
        $data = [
            'holidays' => Holiday::where('start_date', '>', now())->where('status', 'Active')->orderBy('start_date', 'asc')->take(3)->get(),
        ];
        return view('admin.dashboard.index', $data);
    }
}
