<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\LeaveRequest;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\EmployeeLeaveBalance;

class ProcessReservedLeaves extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'leave:process-reserved';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reduce reserved leave days for leaves starting today';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();
        // $today = Carbon::parse('2025-07-03');

        // Get approved leave requests that start today
        $leaveRequests = LeaveRequest::with('employee.employeeDetails')
            ->where('status', 'approved')
            ->whereNull('processed_at')
            ->whereDate('start_date', $today)
            ->get();

        foreach ($leaveRequests as $request) 
        {
            $employee = $request->employee->employeeDetails;
            if (!$employee) continue;

            $policy = $employee->policy;
            if (!$policy) continue;

            // Get the policy detail for this leave type
            $policyDetail = $policy->leaveTypes()->where('leave_type_id', $request->leave_type_id)->first();
            $isAutoApproved = $policyDetail && $policyDetail->auto_approve_requests;

            // Calculate total leave days
            $start = Carbon::parse($request->start_date);
            $end = Carbon::parse($request->end_date);
            $days = $start->diffInDays($end) + 1;
            $year = $start->year;

            $balance = EmployeeLeaveBalance::firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'leave_type_id' => $request->leave_type_id,
                    'year' => $year
                ],
                ['yearly_total' => 0] // Default if new record
            );
            
            if (!$balance) continue;

            DB::transaction(function () use ($balance, $days, $request, $isAutoApproved) {
                $balance->reserved -= $days;
                $balance->used += $days;

                // Only deduct from pending approval if not auto approved
                if (!$isAutoApproved) {
                    $balance->pending_approval = max(0, $balance->pending_approval - $days);
                }
                
                $balance->save();

                $request->processed_at = now();
                $request->save();
            });

            $this->info("Processed reserved days for Employee ID {$employee->id}, Leave ID {$request->id}");
        }

    }
}
