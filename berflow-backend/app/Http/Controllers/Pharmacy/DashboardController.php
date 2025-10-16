<?php
namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->pharmacy) {
            $pharmacy = auth()->user()->pharmacy;
        }

        $quoteService = app('quote-service');
        $dailyQuote   = $quoteService->getQuote('pharmacy');

        // Basic counts
        $prescriptionCount      = $pharmacy->prescriptions()->count();
        $approvedHospitalsCount = $pharmacy->affiliatedHospitals()
            ->where('request_status', 'Approved')
            ->count();
        $pendingHospitalsCount = $pharmacy->affiliatedHospitals()
            ->where('request_status', 'Pending')
            ->count();

        // Get monthly prescription data for current year
        $currentYear          = date('Y');
        $monthlyPrescriptions = $pharmacy->prescriptions()
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        // Initialize all months with 0 count
        $allMonths = [];
        for ($i = 1; $i <= 12; $i++) {
            $allMonths[$i] = $monthlyPrescriptions[$i] ?? 0;
        }

        return view('pharmacy.dashboard.index', [
            'pharmacy'                => $pharmacy,
            'prescriptionCount'       => $prescriptionCount,
            'approvedHospitalsCount'  => $approvedHospitalsCount,
            'pendingHospitalsCount'   => $pendingHospitalsCount,
            'dailyQuote'              => $dailyQuote,
            'monthlyPrescriptionData' => array_values($allMonths),
            'currentYear'             => $currentYear,
        ]);
    }

    public function getYearlyData(Request $request, $year)
    {
        $pharmacy = auth()->user()->pharmacy;

        $monthlyPrescriptions = $pharmacy->prescriptions()
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as count')
            )
            ->whereYear('created_at', $year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('count', 'month')
            ->toArray();

        // Initialize all months with 0 count
        $allMonths = [];
        for ($i = 1; $i <= 12; $i++) {
            $allMonths[$i] = $monthlyPrescriptions[$i] ?? 0;
        }

        return response()->json([
            'data' => array_values($allMonths),
            'year' => $year,
        ]);
    }
}
