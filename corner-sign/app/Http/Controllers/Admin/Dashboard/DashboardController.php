<?php

namespace App\Http\Controllers\Admin\Dashboard;

use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function dashboard(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View|\Illuminate\Contracts\Foundation\Application
    {
        // $dashboardInfo['total_orders'] = Order->count() ?? "0";
        // $dashboardInfo['total_drivers'] = User::where('type', 'Agent')->count() ?? "0";
        // $dashboardInfo['total_agents'] = User::where('type', 'Driver')->count() ?? "0";
        // $dashboardInfo['total_revenue'] = "0.00";
        // $dashboardInfo['net_profit'] = "0.00";
        // CORRECTED:
        $dashboardInfo['total_orders'] = Order::count() ?? "0";
        $dashboardInfo['total_agents'] = User::where('type', 'Agent')->count() ?? "0";
        $dashboardInfo['total_drivers'] = User::where('type', 'Driver')->count() ?? "0";

        // Calculate Total Revenue (sum of charges for completed orders)
        $dashboardInfo['total_revenue'] = Order::where('status', 'Completed')
            ->sum(DB::raw('CAST(charges as DECIMAL(10,2))')) ?? 0.00;

        // Calculate Net Profit (Revenue minus some cost - using 30% platform fee as example)
        $platformFeePercentage = 0.3; // 30% platform fee
        $dashboardInfo['net_profit'] = $dashboardInfo['total_revenue'] * $platformFeePercentage;

        // Format the numbers to 2 decimal places for display
        $dashboardInfo['total_revenue'] = number_format($dashboardInfo['total_revenue'], 2, '.', '');
        $dashboardInfo['net_profit'] = number_format($dashboardInfo['net_profit'], 2, '.', '');

        // Prepare monthly data for the chart
        $monthlyData = Order::where('status', 'Completed')
            ->select(
                DB::raw('MONTHNAME(created_at) as month_name'),
                DB::raw('SUM(CAST(charges as DECIMAL(10,2))) as revenue')
            )
            ->groupBy(DB::raw('MONTHNAME(created_at)'), DB::raw('MONTH(created_at)'))
            ->orderBy(DB::raw('MONTH(created_at)'))
            ->get();

        // Prepare chart data
        $dashboardInfo['monthly_labels'] = $monthlyData->pluck('month_name')->toArray();
        $dashboardInfo['monthly_revenue'] = $monthlyData->pluck('revenue')->toArray();
        $dashboardInfo['monthly_profit'] = array_map(function ($revenue) use ($platformFeePercentage) {
            return $revenue * $platformFeePercentage;
        }, $dashboardInfo['monthly_revenue']);


        return view('admin.dashboard.index', compact('dashboardInfo'));
    }
}
