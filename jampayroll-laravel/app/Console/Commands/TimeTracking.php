<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use App\Enums\RoleEnum;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\TimeTracking as TimeTrackingModel;

class TimeTracking extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'time:tracking';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically create time tracking records';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();
        $dayOfWeek = $today->dayOfWeekIso;

        $employees = Employee::with('user')->whereHas('user',function($query) { $query->where('verify','1'); })->get();
        foreach ($employees as $employee) 
        {
            $exists = TimeTrackingModel::whereDate('clock_in', $today)->where('employee_id', $employee->id)->exists();

            if ($exists) continue;

            $leave = LeaveRequest::where('employee_id', $employee->user->id)->where('status', 'approved')->whereDate('start_date', '<=', $today)->whereDate('end_date', '>=', $today)->first();

            if (in_array($dayOfWeek, [6, 7])) {
                // $status = 'weekend';
                continue;
            } elseif ($leave) {
                $status = 'leave';
            } else {
                $status = 'absent'; // Not weekend or leave, and didn't clock in
                // continue; # skip if not weekend or leave
            }

            TimeTrackingModel::create([
                'user_id' => $employee->user->company_id,
                'employee_id' => $employee->id,
                'leave_type_id' => $leave ? $leave->leave_type_id : null,
                'clock_in' => $today->startOfDay(),
                'clock_out' => $today->startOfDay(),
                'status' => $status,
                'note' => null,
            ]);
        }

        # Handle employees who clocked in but forgot to clock out
        $incomplete = TimeTrackingModel::whereDate('clock_in', $today)->whereNull('clock_out')->whereIn('status', ['present', null])->get();

        foreach ($incomplete as $record) {
            $defaultClockOut = Carbon::parse($record->clock_in)->copy()->setTime(17, 0);// Default 5 PM
    
            $record->update([
                'clock_out' => $defaultClockOut,
            ]);
    
            // $this->info("Auto-clockout applied for employee_id: {$record->employee_id}");
        }
    }
}
