<?php
namespace App\Http\Controllers\Hospital\Billing;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AppointmentLabTest;
use App\Models\BillingInvoice;
use App\Models\Cms1500Claim;
use App\Models\CmsUb04Claim;
use App\Models\Doctor;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Http\Request;

class AccountingController extends Controller
{
    public function index(Request $request)
    {
        $user = $this->getAuthenticatedUser();
        // dd($request->all());

        $claimsData        = $this->getFilteredClaims($request, $user);
        $prescriptionsData = $this->getFilteredPrescriptions($request, $user);
        $labTestsData      = $this->getFilteredLabTests($request, $user);

        // Calculate totals using correct field names
        $totals = [
            'claims'        => $this->calculateClaimsTotal($claimsData['claims']),
            'prescriptions' => $this->calculatePrescriptionsTotal($prescriptionsData['prescriptions']),
            'labTests'      => $this->calculateLabTestsTotal($labTestsData['labTests']),
        ];
        // dd($totals);
        return view('hospital.billing.accounting.index', [
            'allClaims'     => $claimsData['claims'],
            'prescriptions' => $prescriptionsData['prescriptions'],
            'labTests'      => $labTestsData['labTests'],
            'totals'        => $totals,
            'oldInput'      => $request->all(),
            'user'          => $user,
        ]);
    }

    private function getAuthenticatedUser()
    {
        if (auth()->user()->hospital) {
            return auth()->user();
        } elseif (auth()->user()->type == 'Hospital Nurse' || auth()->user()->type == 'Hospital User') {
            return auth()->user()->addedBy;
        }

        return auth()->user(); // fallback
    }

    private function getFilteredClaims(Request $request, $user)
    {
        // Get all user IDs - the hospital itself and doctors added by this hospital
        $userIds = User::where('id', $user->id)
            ->orWhere('added_by', $user->id)
            ->pluck('id');

        // Base queries with whereIn for user_ids
        $billingInvoicesQuery = BillingInvoice::whereIn('user_id', $userIds)
            ->where(function ($query) {
                $query->whereNull('claim_type')
                    ->orWhereNotIn('claim_type', ['cms1500', 'ub04']);
            });

        $cms1500ClaimsQuery = Cms1500Claim::whereIn('user_id', $userIds);
        $cmsUb04ClaimsQuery = CmsUb04Claim::whereIn('user_id', $userIds);

        // Apply period filter
        $this->applyPeriodFilter($request, $billingInvoicesQuery, 'created_at');
        $this->applyPeriodFilter($request, $cms1500ClaimsQuery, 'created_at');
        $this->applyPeriodFilter($request, $cmsUb04ClaimsQuery, 'created_at');

        // Rest of the function remains the same...
        $this->applyCommonFilters($request, $billingInvoicesQuery, 'created_at');
        $this->applyCommonFilters($request, $cms1500ClaimsQuery, 'created_at');
        $this->applyCommonFilters($request, $cmsUb04ClaimsQuery, 'created_at');

        $billingInvoices = $billingInvoicesQuery->orderBy('created_at', 'desc')->get();
        $cms1500Claims   = $cms1500ClaimsQuery->orderBy('created_at', 'desc')->get();
        $cmsUb04Claims   = $cmsUb04ClaimsQuery->orderBy('created_at', 'desc')->get();

        $allClaims = collect()
            ->merge($billingInvoices->map(fn($item) => tap($item, fn($i) => $i['claim_type'] = 'invoice')))
            ->merge($cms1500Claims->map(fn($item) => tap($item, fn($i) => $i['claim_type'] = 'cms1500')))
            ->merge($cmsUb04Claims->map(fn($item) => tap($item, fn($i) => $i['claim_type'] = 'ub04')))
            ->sortByDesc('created_at');

        return [
            'claims'   => $allClaims,
            'oldInput' => $request->all(),
        ];
    }

    private function getFilteredPrescriptions(Request $request, $user)
    {
                                           // 1. Get the hospital ID (from hospitals table)
        $hospitalId = $user->hospital->id; // Direct hospital ID from hospitals table

        // 2. Get all doctor IDs who were added by this hospital user
        $doctorIds = Doctor::whereHas('user', function ($q) use ($user) {
            $q->where('added_by', $user->id);
        })
            ->pluck('id')
            ->toArray();

        $prescriptionsQuery = Prescription::with([
            'pharmacy',
            'appointment.patient.user',
            'appointment.doctor.user',
            'appointment.hospital.user',
        ])
            ->whereHas('appointment', function ($q) use ($hospitalId, $doctorIds) {
                $q->where(function ($query) use ($hospitalId, $doctorIds) {
                    // Appointments at this hospital
                    $query->where('hospital_id', $hospitalId)
                    // Or appointments with doctors added by this hospital
                        ->orWhereIn('doctor_id', $doctorIds);
                });
            });

        // Apply period filter
        $this->applyPeriodFilter($request, $prescriptionsQuery, 'created_at');

        $this->applyCommonFilters($request, $prescriptionsQuery, 'created_at');
        // dd($prescriptionsQuery->toSql(), $prescriptionsQuery->getBindings());

        $prescriptions = $prescriptionsQuery->orderBy('created_at', 'desc')->get();

        return [
            'prescriptions' => $prescriptions,
            'oldInput'      => $request->all(),
        ];
    }

    private function getFilteredLabTests(Request $request, $user)
    {
        $hospitalUserId = $user->id; // Current user's ID (hospital user)

        // 1. Get the actual hospital ID from hospitals table
        $hospitalId = optional($user->hospital)->id;

        // 2. Get all doctor IDs (from doctors table) who were added by this hospital user
        $doctorIds = User::where('added_by', $hospitalUserId)
            ->where('type', 'Doctor')
            ->with('doctor') // Join with doctors table
            ->get()
            ->pluck('doctor.id') // Get actual doctor IDs from doctors table
            ->filter()
            ->toArray();

        // Query lab tests through appointments
        $labTestsQuery = AppointmentLabTest::with([
            'lab',
            'report',
            'appointment.doctor.user',   // Doctor user details
            'appointment.hospital.user', // Hospital user details
        ])
            ->whereHas('appointment', function ($q) use ($hospitalId, $doctorIds) {
                $q->where(function ($query) use ($hospitalId, $doctorIds) {
                    // Appointments at this hospital
                    $query->where('hospital_id', $hospitalId)
                    // Or appointments with doctors added by this hospital
                        ->orWhereIn('doctor_id', $doctorIds);
                });
            });
        // Apply period filter
        $this->applyPeriodFilter($request, $labTestsQuery, 'created_at');

        // Apply date filters
        $this->applyCommonFilters($request, $labTestsQuery, 'created_at');

        $labTests = $labTestsQuery->orderBy('created_at', 'desc')->get();

        // Prepare display names
        $labTests->each(function ($labTest) {
            $labTest->display_name = 'N/A';

            if ($labTest->appointment) {
                if ($labTest->appointment->doctor) {
                    $labTest->display_name = $labTest->appointment->doctor->user->first_name ??
                    $labTest->appointment->doctor->addedBy->first_name ??
                        'N/A';
                } else {
                    $labTest->display_name = optional($labTest->appointment->hospital)->user->first_name . ' (Hospital)';
                }
            }
        });

        return [
            'labTests' => $labTests,
            'oldInput' => $request->all(),
        ];
    }

    private function applyCommonFilters(Request $request, $query, $dateColumn)
    {
        if ($request->filled('start_date')) {
            $query->whereDate($dateColumn, '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate($dateColumn, '<=', $request->end_date);
        }
    }

    private function calculateClaimsTotal($claims)
    {
        return [
            'count'  => $claims->count(),
            'amount' => $claims->sum(function ($claim) {
                return match ($claim['claim_type']) {
                    'cms1500', 'ub04' => $claim->total_charges ?? 0,
                    'invoice' => $claim->total_due ?? 0,
                    default   => 0,
                };
            }),
        ];
    }

    private function calculatePrescriptionsTotal($prescriptionsData)
    {
        $prescriptions = $prescriptionsData ?? collect();

        return [
            'count'  => $prescriptions->count(),
            'amount' => $prescriptions->sum(function ($prescription) {
                return $prescription->bill ?? 0;
            }),
        ];
    }

    private function calculateLabTestsTotal($labTestsData)
    {
        $labTests = $labTestsData ?? collect();

        $reports = $labTests->pluck('report')->filter();

        return [
            'count'  => $reports->count(),
            'amount' => $reports->sum('bill') ?? 0,
        ];
    }

    private function applyPeriodFilter(Request $request, $query, $dateColumn)
    {
        if (! $request->filled('period')) {
            return;
        }
        $period = $request->input('period', 'DAY');
        $now    = now();

        switch ($period) {
            case 'DAY':
                $query->whereDate($dateColumn, $now->toDateString());
                break;
            case 'WEEK':
                $query->whereBetween($dateColumn, [
                    $now->startOfWeek()->toDateString(),
                    $now->endOfWeek()->toDateString(),
                ]);
                break;
            case 'MONTH':
                $query->whereMonth($dateColumn, $now->month)
                    ->whereYear($dateColumn, $now->year);
                break;
        }
    }
}
