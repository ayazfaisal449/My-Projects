<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Helpers\InitS;
use App\Enums\RoleEnum;
use App\Models\Company;
use App\Models\Employee;
use Carbon\CarbonPeriod;
use App\Models\LeaveType;
use App\Models\LeaveRequest;
use App\Models\TimeTracking;
use Illuminate\Http\Request;
use App\Models\AssignEvaluation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function companyDashboard() 
    {
        try {
            $user_id = InitS::getUserId();
            $user = User::find($user_id);
            $company = $user->company;
            $currentMonth = Carbon::now()->month; 
            $currentYear = Carbon::now()->year;
            $today = Carbon::today();
            $employees = $user->employees;

            // Total Counts
            $employeeCount = $user->employees()->count();
            $currentPayroll = $company->defaultPayroll()->latest()->first();

            $monthlyPayrollCost = 0;
            $payrolles = $company->payrolls()
                ->whereYear('check_date', $currentYear)
                ->whereMonth('check_date', $currentMonth)
                ->get();
            foreach ($payrolles as $payroll) {
                $payrollItems = $payroll->payrollItems;
                foreach ($payrollItems as $item) {
                    $monthlyPayrollCost = $monthlyPayrollCost + $item->gross_salary;
                }
            }
            
            $totalSickLeave = 0;
            $toaalVicationLeave = 0;
            $leaveRequests = LeaveRequest::where('user_id', $user_id)
                             ->whereDate('created_at', now())
                             ->get();
            foreach ($leaveRequests as $req) {
                if ($req->leaveType->title == 'Sick Leave' || $req->leaveType->title == 'sick leave' || $req->leaveType->title == 'sickleave') {
                    $totalSickLeave = $totalSickLeave + 1;
                }

                if ($req->leaveType->title == 'Vacation Leave' || $req->leaveType->title == 'vacation leave' || $req->leaveType->title == 'vacationleave') {
                    $totalSickLeave = $totalSickLeave + 1;
                }
            }

            $presentToday = TimeTracking::where('user_id',$user_id)
                            ->whereDate('clock_in', $today)
                            ->pluck('employee_id') 
                            ->unique(); 

            $totalEmployees = $employees->count();
            $totalPresent = $presentToday->count();
            $totalAbsent = $totalEmployees - $totalPresent;
            $pieChat = [$toaalVicationLeave, $totalSickLeave, $totalPresent, $totalAbsent];

            // Get approved leaves grouped by month
            $approvedLeavesByMonth = LeaveRequest::selectRaw('MONTH(start_date) as month, COUNT(*) as total')
                ->where('user_id', $user_id)
                ->whereYear('start_date', $currentYear)
                ->where('status', 'approved')
                ->groupByRaw('MONTH(start_date)')
                ->pluck('total', 'month');

            // Fill in months with 0 if no data exists
            $monthlyLeaveData = [];
            for ($i = 1; $i <= 12; $i++) {
                $monthlyLeaveData[] = $approvedLeavesByMonth[$i] ?? 0;
            }

            $presentData    = [];
            $absentData     = [];

            for ($month = 1; $month <= 12; $month++) 
            {
                $start = Carbon::create($currentYear, $month, 1);
                $end = $start->copy()->endOfMonth();

                // Prevent future dates
                if ($start->gt(now())) {
                    continue;
                }

                $daysInMonth = [];
                for ($date = $start->copy(); $date->lte($end) && $date->lte(now()); $date->addDay()) {
                    // Skip weekends
                    if ($date->isWeekend()) {
                        continue;
                    }
                    $daysInMonth[] = $date->toDateString();
                }

                // Get unique employee_ids who clocked in on working days only (no weekends, no future)
                $presentEmployees = TimeTracking::where('user_id', $user_id)
                    ->whereDate('clock_in', '<=', now())
                    ->whereYear('clock_in', $currentYear)
                    ->whereMonth('clock_in', $month)
                    ->whereNotIn(DB::raw('DAYOFWEEK(clock_in)'), [1, 7]) // 1 = Sunday, 7 = Saturday
                    ->pluck('employee_id')
                    ->unique();

                $presentCount = $presentEmployees->count();
                $absentCount = $presentCount > 0 ? $totalEmployees - $presentCount : 0;

                $presentData[] = $presentCount;
                $absentData[] = $absentCount;
            }

            // Monthly Recruitment Summary
            $shortlisted = 0;
            $pending = 0;
            $scheduled = 0;
            $offering = 0;
            $joined = 0;

            $jobs = $company->jobs;

            foreach ($jobs as $job) 
            {
                $applicants = $job->applicants()->whereDate('schedule_interview','>=',now())->get();

                foreach ($applicants as $applicant) {
                    if ($applicant->status == 'shortlisted') {
                        $shortlisted++;
                    }
                    
                    if ($applicant->status == 'applied') {
                        $pending++;
                    }

                    if ($applicant->schedule_interview != null) {
                        $scheduled++;
                    }

                    if ($applicant->status == 'offering') {
                        $offering++;
                    }

                    if ($applicant->status == 'hired') {
                        $joined++;
                    }
                }
            }

            $upcommingEvaluation = AssignEvaluation::where('company_id',$company->id)->count();
            $recruitmentSummary = [$shortlisted,$pending,$scheduled,$upcommingEvaluation,$offering,$joined];

            // Announcements
            $birthdayEmployees = Employee::whereRelation('user',function($query) use($company) {
                $query->where('company_id',$company->user_id);
            })
            ->whereMonth('dob', $today->month)
            ->whereDay('dob', $today->day)
            ->get();

            $leaveRequests = LeaveRequest::with(['employee', 'user'])
            ->where('user_id',$user_id)
            ->whereDate('end_date', '>=', $today)
            ->where('status', 'approved')
            ->orderBy('id','DESC')
            ->get();

            return view('admin.dashboard',compact(
                'employeeCount',
                'currentPayroll',
                'monthlyPayrollCost',
                'pieChat',
                'monthlyLeaveData',
                'presentData',
                'absentData',
                'recruitmentSummary',
                'birthdayEmployees',
                'leaveRequests'
            ));
        } catch (\Exception $e) {
            Log::error('Dashboard error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function getPieChartData(Request $request)
    {
        try {
            $user_id = InitS::getUserId();
            $user = auth()->user();
            $date = $request->date == 'yesterday' ? Carbon::yesterday() : Carbon::today();

            $employees = $user->employees;
            $totalEmployees = $employees->count();

            // Leaves
            $leaveRequests = LeaveRequest::where('user_id', $user_id)
                ->whereDate('created_at', $date)
                ->get();

            $totalSickLeave = 0;
            $totalVacationLeave = 0;

            foreach ($leaveRequests as $req) {
                $title = strtolower($req->leaveType->title);
                if (in_array($title, ['sick leave', 'sickleave'])) {
                    $totalSickLeave++;
                } elseif (in_array($title, ['vacation leave', 'vacationleave'])) {
                    $totalVacationLeave++;
                }
            }

            // Present
            $presentToday = TimeTracking::where('user_id', $user_id)
                ->whereDate('clock_in', $date)
                ->pluck('employee_id')
                ->unique();

            $totalPresent = $presentToday->count();
            $totalAbsent = $totalEmployees - $totalPresent;

            return response()->json([
                'data' => [
                    $totalVacationLeave,
                    $totalSickLeave,
                    $totalPresent,
                    $totalAbsent,
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Pie Chart Data Error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to fetch data'], 500);
        }
    }

    public function employeeDashboard() 
    {
        try {
            $user =  auth()->user();
            $companyUser = User::find($user->company_id);
            $company = $companyUser->company;
            $employeeDetails = $user->employeeDetails;
            $today = Carbon::today();
            $empId = auth()->user()->employee->id;

            $employeeId = auth()->user()->employee->id;
            $openAttendance = TimeTracking::where('employee_id', $employeeId)
            ->whereNotNull('clock_in')
            ->whereNull('clock_out')->latest()->first();

            $hasClockedToday = TimeTracking::where('employee_id', $employeeId)
            ->whereDate('clock_in', now()->toDateString())
            ->whereNotNull('clock_in')->whereNotNull('clock_out')->exists();

            $todayClocked = TimeTracking::where('employee_id', $employeeId)
            ->whereDate('clock_in', now()->toDateString())->first();

            
            $leaves = LeaveType::where('status','1')->pluck('title')->toArray();
            $statuses = array_merge($leaves, ['weekend','absent']);

            // Top Cards Calculation **************
            # Basic Salary
            $basicSalary = $employeeDetails->compensations()->whereRelation('payTypes',function($query){
                $query->where('pay_type','Regular');
            })->value('amount');
            // ****************

            #Leave Taken ***********************
            $leaveTaken = LeaveRequest::where('employee_id',$user->id)
                ->where('status','approved')
                ->whereYear('start_date', date('Y'))
                ->count();
            // ***********

            // Announcements *******************
            $birthdayEmployees = Employee::whereRelation('user',function($query) use($company) {
                $query->where('company_id',$company->user_id);
            })
            ->whereMonth('dob', $today->month)
            ->whereDay('dob', $today->day)
            ->get();

            $leaveRequests = LeaveRequest::with(['employee', 'user'])
                ->where('user_id',$company->user_id)
                ->whereDate('end_date', '>=', $today)
                ->where('status', 'approved')
                ->orderBy('id','DESC')
                ->get();
            // **************************

            // Get Gross Salary: **********************
            $startDate = Carbon::now()->startOfMonth();
            $endDate   = Carbon::now()->endOfMonth();

            $regularComp = $employeeDetails->compensations()
            ->whereHas('payTypes', fn($q) => $q->where('pay_type', 'Regular'))
            ->first();

            if (!$regularComp) {
                $grossSalary = 0;
            } else {
                $baseSalary = (float) $regularComp->amount;
                $rateType   = $regularComp->pay_rate;

                // Hourly rate conversion
                $hourlyRate = match ($rateType) {
                    'hour'  => $baseSalary,
                    'year'  => $baseSalary / 2080,
                    default => $baseSalary / 160, 
                };

                // 2. Additional compensations
                $additionalAmount = 0;
                $additionalComps = $employeeDetails->compensations()
                    ->whereHas('payTypes', fn($q) => $q->where('pay_type', '!=', 'Regular'))
                    ->get();

                foreach ($additionalComps as $comp) {
                    $amount = (float) $comp->amount;
                    $rate   = $comp->pay_rate;

                    $converted = match ($rate) {
                        'hour'  => $amount,
                        'year'  => $amount / 2080,
                        default => $amount / 160,
                    };

                    $additionalAmount += $converted;
                }

                // 3. Get attendance for current month
                $attns = TimeTracking::where('employee_id', $empId)
                    ->whereBetween('clock_in', [$startDate, $endDate])
                    ->whereNotNull('clock_in')
                    ->whereNotNull('clock_out')
                    ->get();

                $totalMinutes = 0;
                $overtimeMinutes = 0;
                $stdPerDayMin = (optional($employeeDetails->companyDetails)->per_day ?? 8) * 60;

                foreach ($attns as $att) {
                    $min = Carbon::parse($att->clock_in)
                        ->diffInMinutes(Carbon::parse($att->clock_out));
                    $totalMinutes += $min;
                    $overtimeMinutes += max(0, $min - $stdPerDayMin);
                }

                $totalHours    = round($totalMinutes / 60, 2);
                $overtimeHours = round($overtimeMinutes / 60, 2);
                $overtimePay   = $overtimeHours * $hourlyRate * 1.5;

                // 4. Calculate gross
                $grossSalary = $rateType === 'hour'
                    ? ($totalHours * $hourlyRate) + $overtimePay + $additionalAmount
                    : $baseSalary + $overtimePay + $additionalAmount;
            }
            // ************************

            // Late Arrival ****************
            $scheduledStart = optional($employeeDetails->companyDetails)->start_time ?? '09:00:00';
            $attendances = TimeTracking::where('employee_id', $empId)
            ->whereBetween('clock_in', [$startDate, $endDate])
            ->whereNotNull('clock_in')
            ->get();

            $totalLateArrivals = 0;
            foreach ($attendances as $att) {
                $clockInTime = Carbon::parse($att->clock_in);
                $scheduledTime = Carbon::parse($clockInTime->format('Y-m-d') . ' ' . $scheduledStart);
                // ->addMinutes(15);

                if ($clockInTime->gt($scheduledTime)) {
                    $totalLateArrivals++;
                }
            }

            // OverTime Hours:
            $stdPerDayMin = (optional($employeeDetails->companyDetails)->per_day ?? 8) * 60;
            $attn = TimeTracking::where('employee_id', $empId)
                ->whereBetween('clock_in', [$startDate, $endDate])
                ->whereNotNull('clock_in')
                ->whereNotNull('clock_out')
                ->get();

            $totalOvertimeMinutes = 0;
            foreach ($attns as $att) {
                $workedMinutes = Carbon::parse($att->clock_in)
                    ->diffInMinutes(Carbon::parse($att->clock_out));

                $breakMinutes = 60;
                $netWorkedMinutes = $workedMinutes - $breakMinutes;

                if ($netWorkedMinutes > $stdPerDayMin) {
                    $totalOvertimeMinutes += $netWorkedMinutes - $stdPerDayMin;
                }
            }
            // $totalOvertimeHours = round($totalOvertimeMinutes / 60, 2);

            // Convert to hours & minutes format
            $overtimeHours = floor($totalOvertimeMinutes / 60);
            $overtimeMinutes = $totalOvertimeMinutes % 60;
            $overtimeFormatted = sprintf('%dh %02dm', $overtimeHours, $overtimeMinutes);
    
            return view('employee.dashboard', compact('overtimeFormatted','totalLateArrivals','grossSalary','leaveRequests','birthdayEmployees','basicSalary','leaveTaken','openAttendance', 'hasClockedToday', 'todayClocked', 'statuses'));
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Dashboard error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function attendance(Request $request)
    {
        $employeeId = auth()->user()->employee->id;
        
        # Get all possible years from attendance data
        $availableYears = TimeTracking::where('employee_id', $employeeId)
            ->selectRaw('YEAR(clock_in) as year')
            ->groupBy('year')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();

        # If no attendance records exist, default to current year
        if (empty($availableYears)) {
            $availableYears = [date('Y')];
        }

        $selectedYear = $request->input('year', $availableYears[0]);

        # Get attendance records for the selected year
        $attendanceData = TimeTracking::with(['leaveType'])
            ->where('employee_id', $employeeId)
            ->whereYear('clock_in', $selectedYear)
            ->get()
            ->groupBy([
                function ($item) {
                    # group by month
                    return Carbon::parse($item->clock_in)->format('m');
                },
                function ($item) {
                    # group by day
                    return Carbon::parse($item->clock_in)->format('d');
                }
            ]);

        return view('employee.attendance', compact('attendanceData', 'selectedYear', 'availableYears'));
    }

    public function clockIn() 
    {
        try {
            $userId = InitS::getUserId();
            $employeeId = auth()->user()->employee->id;
            $hasClockedToday = TimeTracking::where('employee_id', $employeeId)->whereDate('clock_in', now()->toDateString())->exists();
            if ($hasClockedToday) {
                return to_route('employee.dashboard')->with('error', 'Request already made today.');
            }
            TimeTracking::create([
                'user_id' => $userId,
                'employee_id' => $employeeId,
                'clock_in' => now(),
                'status' => 'present',
            ]);
            return to_route('employee.dashboard');
        } catch (\Exception $e) {
            return to_route('employee.dashboard')->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function clockOut() 
    {
        try {
            $employeeId = auth()->user()->employee->id;
            $hasClockedToday = TimeTracking::where('employee_id', $employeeId)
            ->whereDate('clock_in', now()->toDateString())->whereNotNull('clock_in')->whereNull('clock_out')->doesntExist();
            if ($hasClockedToday) {
                return to_route('employee.dashboard')->with('error','You have already clocked out today.');
            }
            $openAttendance = TimeTracking::where('employee_id', $employeeId)
            ->whereNull('clock_out')->latest()->first();
            $openAttendance->update(['clock_out' => now()]);
            return to_route('employee.dashboard');
        } catch (\Exception $e) {
            return to_route('employee.dashboard')->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function attendanceNote(Request $request) 
    {
        try {
            $userId = InitS::getUserId();
            $employeeId = auth()->user()->employee->id;
            $hasClockedToday = TimeTracking::where('employee_id', $employeeId)
            ->where(function($query) {
                $query->whereDate('clock_in', now()->toDateString())
                ->orWhereDate('created_at', now()->toDateString());
            })
            // ->whereNotNull('clock_out')
            ->exists();
            if ($hasClockedToday) {
                return to_route('employee.dashboard')->with('error','Request already sent.');
            }
            TimeTracking::create([
                'user_id' => $userId,
                'employee_id' => $employeeId,
                'note' => $request->input('note'),
            ]);
            return to_route('employee.dashboard')->with('success','Note sent successfully.');
        } catch (\Exception $e) {
            return to_route('employee.dashboard')->with('error', 'Something went wrong. Please try again.');
        }
    }
}
