<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $currentYear  = date('Y');
        $previousYear = $currentYear - 1;

        // Get payment totals for current and previous year
        $currentYearPayments = auth()->user()->payments()
            ->whereYear('payment_date', $currentYear)
            ->sum('final_amount');

        $previousYearPayments = auth()->user()->payments()
            ->whereYear('payment_date', $previousYear)
            ->sum('final_amount');

        // Calculate growth percentage (handle division by zero)
        $growthPercentage = 0;
        if ($previousYearPayments > 0) {
            $growthPercentage = round(
                (($currentYearPayments - $previousYearPayments) / $previousYearPayments) * 100
            );
        } elseif ($currentYearPayments > 0) {
            $growthPercentage = 100; // infinite growth from 0
        }

        $data = [
            'invoicesCount'  => auth()->user()->invoices()->count(),
            'paymentsCount'  => auth()->user()->payments()->count(),
            'documentsCount' => Document::where('type', 'admin')->count(),
            'brokersCount'   => auth()->user()->brokers()->count(),
            'paymentGrowth'  => $growthPercentage,
            'currentYear'    => $currentYear,
        ];

        return view('client.dashboard.index', $data);
    }
    public function getPaymentChartData()
    {
        $currentYear = date('Y');

        // Get advance payments by month
        $advancePayments = Auth::user()->payments()
            ->selectRaw('MONTH(payment_date) as month, SUM(advance_received) as total')
            ->whereYear('payment_date', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Get final payments by month
        $finalPayments = Auth::user()->payments()
            ->selectRaw('MONTH(payment_date) as month, SUM(final_amount) as total')
            ->whereYear('payment_date', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month')
            ->toArray();

        // Initialize all months with 0 values
        $allMonths   = range(1, 12);
        $advanceData = array_fill(0, 12, 0);
        $finalData   = array_fill(0, 12, 0);
        $totalData   = array_fill(0, 12, 0);

        foreach ($allMonths as $month) {
            if (isset($advancePayments[$month])) {
                $advanceData[$month - 1] = $advancePayments[$month];
            }
            if (isset($finalPayments[$month])) {
                $finalData[$month - 1] = $finalPayments[$month];
                $totalData[$month - 1] = $advanceData[$month - 1] + $finalData[$month - 1];
            }
        }

        return response()->json([
            'labels'  => ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
            'advance' => $advanceData,
            'final'   => $finalData,
            'total'   => $totalData,
        ]);
    }
}
