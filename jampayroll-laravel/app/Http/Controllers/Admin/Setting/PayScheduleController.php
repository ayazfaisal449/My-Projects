<?php

namespace App\Http\Controllers\Admin\Setting;

use Carbon\Carbon;
use App\Helpers\InitS;
use App\Models\LeaveType;
use App\Models\PaySchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class PayScheduleController extends Controller
{
    public function index() 
    {
        try {
            $companyId   = InitS::getCompanyId();
            $paySchedules = PaySchedule::where('company_id', $companyId)->get();
            return view('admin.settings.pay_schedule_lists', compact('paySchedules'));
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function payscheduleList($id)
    {
        try {
            $companyId   = InitS::getCompanyId();
            $paySchedule = PaySchedule::find($id);
            $periods     = [];
    
            if ($paySchedule) {
                $currentFrom = Carbon::parse($paySchedule->pay_start_date);
                $currentTo   = Carbon::parse($paySchedule->pay_end_date);
                $today       = Carbon::today();
                $freq        = strtolower($paySchedule->payroll_frequency);
    
                for ($i = 0; $i < 10; $i++) {
                    // Determine status
                    if ($today->lt($currentFrom)) {
                        $status = 'Upcoming';
                    } elseif ($today->between($currentFrom, $currentTo)) {
                        $status = 'Current';
                    } else {
                        $status = 'Past';
                    }
    
                    // Store the period
                    $periods[] = [
                        'from'       => $currentFrom->format('d-M-Y'),
                        'to'         => $currentTo->format('d-M-Y'),
                        'check_date' => $currentTo->copy()->addDay()->format('d-M-Y'),
                        'status'     => $status,
                    ];
    
                    // Move to next period
                    $currentFrom = $currentTo->copy()->addDay();
    
                    switch ($freq) {
                        case 'weekly':
                            $currentTo = $currentFrom->copy()->addDays(6); // 7-day cycle
                            break;
    
                        case 'bi-weekly':
                            $currentTo = $currentFrom->copy()->addDays(13); // 14-day cycle
                            break;
    
                        case 'semi-monthly':
                            if ($currentFrom->day <= 15) {
                                $currentTo = $currentFrom->copy()->day(15);
                            } else {
                                $currentTo = $currentFrom->copy()->endOfMonth();
                            }
                            break;
    
                        case 'monthly':
                            $currentTo = $currentFrom->copy()->addMonth()->subDay(); // E.g., 06-Jul to 05-Aug
                            break;
    
                        case 'quarterly':
                            $currentTo = $currentFrom->copy()->addMonthsNoOverflow(3)->subDay();
                            break;
    
                        case 'semi-annually':
                            $currentTo = $currentFrom->copy()->addMonthsNoOverflow(6)->subDay();
                            break;
    
                        case 'annually':
                            $currentTo = $currentFrom->copy()->addYearNoOverflow()->subDay();
                            break;
    
                        default:
                            // fallback to weekly
                            $currentTo = $currentFrom->copy()->addDays(6);
                            break;
                    }
                }
            }
    
            return view("admin.settings.pay_schedule", compact('paySchedule', 'periods'));
        } catch (\Throwable $e) {
            report($e);
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function storePaySchedule(Request $request) 
    {
        $request->validate([
            'name' => 'required|string',
            'payroll_frequency' => 'required|string|max:255',
            'paycheck_date' => 'required|date',
            'pay_start_date' => 'required|date',
            'pay_end_date' => 'required|date',
        ]);

        try {
            $company_id = InitS::getCompanyId();
            PaySchedule::create([
                'name' => $request->name,
                'created_by' => auth()->user()->id,
                'company_id' => $company_id,
                'payroll_frequency' => $request->payroll_frequency,
                'paycheck_date' => $request->paycheck_date,
                'pay_start_date' => $request->pay_start_date,
                'pay_end_date' => $request->pay_end_date,
                'upcoming_payroll' => '3_days'
            ]);
            return redirect()->back()->with('success', 'Pay Schedule updated successfully.');
        } catch (\Exception $e) {
            Log::error(' update Pay Schedule error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }

    }

    public function updatePaySchedule(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'payroll_frequency' => 'required|string|max:255',
            'paycheck_date' => 'required|date',
            'pay_start_date' => 'required|date',
            'pay_end_date' => 'required|date',
        ]);

        try {
            $paySchedule = PaySchedule::findOrFail($id);
            $paySchedule->update([
                'name' => $request->name,
                'payroll_frequency' => $request->payroll_frequency,
                'paycheck_date' => $request->paycheck_date,
                'pay_start_date' => $request->pay_start_date,
                'pay_end_date' => $request->pay_end_date,
            ]);

            return redirect()->back()->with('success', 'Pay Schedule updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function updatePayScheduleNotification(Request $request,$id) 
    {
        $request->validate([
            'upcoming_payroll' => 'required|string|max:255',
        ]);

        try {
            $paySchedule = PaySchedule::find($id);
            $paySchedule->update([
                'upcoming_payroll' => $request->input('upcoming_payroll'),
            ]);
            return redirect()->route('settings.payschedule')->with('success', 'Pay Schedule updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function deletePaySchedule($id)  
    {
        try {
            $paySchedule = PaySchedule::find($id);
            $paySchedule->delete();
            return redirect()->back()->with('success', 'Pay Schedule deleted successfully.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
