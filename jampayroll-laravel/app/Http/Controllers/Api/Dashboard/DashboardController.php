<?php

namespace App\Http\Controllers\Api\Dashboard;

use Carbon\Carbon;
use App\Helpers\InitS;
use App\Models\Employee;
use App\Models\TimeTracking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\Dashboard\ClockResource;
use App\Http\Requests\Dashboard\AttendanceRequest;
use App\Http\Resources\Dashboard\AttendanceStructureResource;

class DashboardController extends Controller
{

    public function attendance(): ClockResource
    {
        $employeeId = auth()->user()->employee->id;
        $todayClocked = TimeTracking::where('employee_id', $employeeId)
            ->whereDate('clock_in', now()->toDateString())->first();
        return ClockResource::make($todayClocked)->additional([
            'success' => true,
            'message' => 'Record Fetched Successfully!!'
        ]);
    }

    public function attendanceHistory(AttendanceRequest $request): AttendanceStructureResource
    {
        // $employeeId = auth()->user()->employee->id;
        // $year = $request->input('year', Carbon::now()->year);
        // $month = $request->input('month', Carbon::now()->month);

        // // Create date range for the month
        // $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        // $endDate = Carbon::create($year, $month, 1)->endOfMonth();

        // $baseQuery = TimeTracking::where('employee_id', $employeeId)
        //     ->whereBetween('clock_in', [$startDate, $endDate]);

        // $presentCount = (clone $baseQuery)->where('status', 'present')->count();
        // $absentCount = (clone $baseQuery)->where('status', 'absent')->count();
        // $leaveCount = (clone $baseQuery)->where('status', 'leave')->count();
        
        // $payableHours = Employee::where('id', $employeeId)->first()->companyDetails->per_day;

        return AttendanceStructureResource::make($request)->additional([
            // 'present' => $presentCount,
            // 'absent' => $absentCount,
            // 'leave' => $leaveCount,
            // 'payableHours' => $payableHours,
            'success' => true,
            'message' => 'Record Fetched Successfully!!'
        ]);
    }

    public function clockIn(): ClockResource
    {
        try {
            $employeeId = auth()->user()->employee->id;
            $userId = InitS::getUserId();
            $hasClockedToday = TimeTracking::where('employee_id', $employeeId)->whereDate('clock_in', now()->toDateString())->exists();
            if ($hasClockedToday) {
                return ClockResource::make(null)->additional([
                    'success' => false,
                    'message' => 'You have already clocked in today.',
                ]);
            }
            $clockIn = TimeTracking::create(['user_id' => $userId,'employee_id' => $employeeId,'clock_in' => now(),'status'=>'present']);
            return ClockResource::make($clockIn)->additional([
                'success' => true,
                'message' => 'Clock in successfully',
            ]);
        } catch (\Exception $e) {
            return ClockResource::make(null)->additional([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
            ]);
        }
    }

    public function clockOut(): ClockResource
    {
        try {
            $employeeId = auth()->user()->employee->id;
            $hasClockedToday = TimeTracking::where('employee_id', $employeeId)
            ->whereDate('clock_in', now()->toDateString())->whereNotNull('clock_in')->whereNull('clock_out')->doesntExist();
            if ($hasClockedToday) {
                return ClockResource::make(null)->additional([
                    'success' => false,
                    'message' => 'You have already clocked out today.',
                ]);
            }
            $clockOut = TimeTracking::where('employee_id', $employeeId)
            ->whereNull('clock_out')->latest()->first();
            $clockOut->update(['clock_out' => now()]);
            return ClockResource::make($clockOut)->additional([
                'success' => true,
                'message' => 'Clock out successfully',
            ]);
        } catch (\Exception $e) {
            return ClockResource::make(null)->additional([
                'success' => false,
                'message' => 'Something went wrong. Please try again.',
            ]);
        }
    }
}
