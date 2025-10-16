<?php

namespace App\Http\Controllers\Admin\EmployeeManagement;

use Carbon\Carbon;
use App\Models\Employee;
use App\Models\LeaveType;
use App\Models\TimeTracking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TimeTrackingController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        
        $attendanceQuery = $user->timeTrackings()->with(['employee.companyDetails']);
        $attendanceQuery->when($request->has('date') && $request->query('date') != null, function ($query) use ($request) {
            $date = Carbon::parse($request->input('date'));
            $query->whereDate('clock_in', $date);
        }, function ($query) {
            $query->whereDate('clock_in', now()->toDateString());
        });
        $attendanceQuery->when($request->has('status') && $request->query('status') != null, function ($query) use ($request) {
            $query->where('status', $request->input('status'));
        });
        $attendances = $attendanceQuery->orderBy('clock_in', 'desc')->get();
        $leaves = LeaveType::where('status','1')->pluck('title')->toArray();
        $statuses = array_merge($leaves, ['weekend','absent']);
        return view('admin.employee.time_tracking', compact('attendances','statuses'));
    }

    public function attendance(Request $request) 
    {
        if ($request->has('month') && $request->query('month') != null) {
            $month = Carbon::parse($request->query('month'))->format('m');
            $year = Carbon::parse($request->query('month'))->format('Y');
        } else {
            $month = Carbon::now()->format('m');
            $year = Carbon::now()->format('Y'); 
        }
        
        $date = Carbon::createFromDate($year, $month, 1);
        $daysInMonth = $date->daysInMonth;
    
        // Fetch all employees
        $user = auth()->user();
        $employees = Employee::whereHas('user',function($query) { $query->where('company_id',auth()->id())->where('verify','1'); })->orderBy('created_at', 'desc')->get();
    
        // Group attendance by employee and day
        $attendanceData = TimeTracking::whereMonth('clock_in', $month)
            ->whereYear('clock_in', $year)
            ->when($request->has('type') && $request->query('type') != null, function ($query) use ($request) {
                $query->where('status', $request->query('type'));
            })
            ->get()
            ->groupBy(['employee_id', function ($item) {
                return Carbon::parse($item->clock_in)->format('d');
            }]);
    
        return view('admin.employee.attendance', compact('employees', 'attendanceData', 'month', 'year','daysInMonth'));
    }

    public function attendanceUpdate(Request $request, $id)
    {
        $validated = $request->validate(['clock_in' => 'required','clock_out' => 'nullable']);
        $attendance = auth()->user()->timeTrackings()->findOrFail($id);
        $existingClockInDate = Carbon::parse($attendance->clock_in)->toDateString();
        $clockIn = $existingClockInDate . ' ' . $validated['clock_in'];
        if (isset($validated['clock_out'])) {
            $existingClockOutDate = Carbon::parse($attendance->clock_out)->toDateString();
            $clock_out = $existingClockOutDate . ' ' . $validated['clock_out'];
        }
        $attendance->update(['clock_in' => $clockIn, 'clock_out' => $clock_out ?? null]);
        return to_route('emp.time-tracking.lists')->with('success', 'Attendance updated successfully.');
    }
}
