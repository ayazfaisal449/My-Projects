<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Hospital;
use App\Models\Lab;
use App\Models\Owner;
use App\Models\Pharmacy;
use App\Models\UserSubscription;
use App\Services\PaymentService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function index()
    {
        $metrics = $this->paymentService->getMetricsSummary();

        // Get last 5 months revenue data from user_subscriptions (completed payments)
        $revenueData = UserSubscription::selectRaw('
            DATE_FORMAT(created_at, "%M") as month,
            SUM(calculated_price) as revenue,
            MONTH(created_at) as month_num
        ')
            ->where('created_at', '>=', now()->subMonths(5))
            ->where('status', 'active') // Assuming active subscriptions are paid
            ->groupBy('month', 'month_num')
            ->orderBy('month_num', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'month'  => $item->month,
                    'amount' => $item->revenue,
                    'trend'  => ($item->revenue >= 0) ? 1 : 0,
                ];
            })
            ->toArray();

        // Get package distribution from active subscriptions with default colors
        $packageData = UserSubscription::selectRaw('
            subscription_plans.name as package,
            COUNT(*) as count
        ')
            ->join('subscription_plans', 'user_subscriptions.subscription_plan_id', '=', 'subscription_plans.id')
            ->where('user_subscriptions.status', 'active')
            ->where('subscription_plans.is_active', true)
            ->groupBy('package')
            ->get()
            ->map(function ($item, $index) {
                // Assign default colors based on index if no color column exists
                $colors = ['#1F36C7', '#22C7B8', '#071230', '#4CAF50', '#FF5722'];
                return [
                    'package' => $item->package,
                    'color'   => $colors[$index % count($colors)],
                    'count'   => $item->count,
                ];
            })
            ->toArray();

        // Calculate percentages for packages
        $totalSubscriptions = array_sum(array_column($packageData, 'count'));
        foreach ($packageData as &$package) {
            $package['percentage'] = round(($package['count'] / $totalSubscriptions) * 100);
        }

        return view('admin.dashboard.index', [
            'dailyQuote'    => app('quote-service')->getQuote('admin'),
            'ownerCount'    => Owner::count(),
            'hospitalCount' => Hospital::count(),
            'labCount'      => Lab::count(),
            'pharmacyCount' => Pharmacy::count(),
            'doctorCount'   => Doctor::count(),
            'metrics'       => $metrics,
            'revenueData'   => $revenueData,
            'packageData'   => $packageData,
        ]);
    }

    public function revenueData(Request $request)
    {
        $year = $request->query('year', date('Y'));

        $revenueData = UserSubscription::selectRaw('
            DATE_FORMAT(created_at, "%M") as month,
            SUM(calculated_price) as revenue,
            MONTH(created_at) as month_num
        ')
            ->whereYear('created_at', $year)
            ->where('status', 'active') // Assuming active subscriptions are paid
            ->groupBy('month', 'month_num')
            ->orderBy('month_num', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'month'  => $item->month,
                    'amount' => $item->revenue,
                    'trend'  => ($item->revenue >= 0) ? 1 : 0,
                ];
            });

        return response()->json($revenueData);
    }
}
