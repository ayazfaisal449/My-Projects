<?php

namespace App\Http\Controllers\Employee;

use Carbon\Carbon;
use App\Models\User;
use App\Helpers\InitS;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\EmployeeLeaveBalance;
use App\Models\LeaveRequest as LeaveModel;
use App\Http\Requests\Employee\Setting\LeaveRequest;

class LeaveRequestController extends Controller
{
    public function index()
    {
        try {
            $company_user_id=InitS::getCompanyId();
            $user = User::find($company_user_id);
            $leaveTypes = LeaveType::orderby('title', 'asc')->where('company_id',$user->company->id)->where('status','1')->get();
            $requests = LeaveModel::with(['leaveType'])->where('employee_id', auth()->id())->latest('id')->get();
            return view('employee.leaves.index', compact('leaveTypes', 'requests'));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong, please try again later.');
        }
    }

    public function store(LeaveRequest $request) 
    {
        try {
            $user = auth()->user();
            $validated = $request->validated();
            $validated['user_id'] = InitS::getUserId();
            $validated['employee_id'] = auth()->id();

            $policy = $user->employeeDetails->policy;

            if (!$policy) {
                return redirect()->back()
                    ->with('error', 'You are not eligible for this leave type.');
            }

            $start = Carbon::parse($validated['start_date']);
            $end = Carbon::parse($validated['end_date']);
            $days = $start->diffInDays($end) + 1;
            $year = $start->year;

            $policyDeatail = $policy->leaveTypes()->where('leave_type_id', $request->leave_type_id)->first();
            if ($policyDeatail && $policyDeatail->auto_approve_requests) 
            {
                $balance = EmployeeLeaveBalance::firstOrCreate(
                    [
                        'employee_id' => auth()->user()->employeeDetails->id,
                        'leave_type_id' => $validated['leave_type_id'],
                        'year' => $start->year,
                    ],
                    ['pending_approval' => 0, 'yearly_total' => 0] // Default if new record
                );

                if ($start->isFuture()) {
                    $balance->reserved += $days;
                } else {
                    $balance->used += $days;
                }

                $balance->yearly_total = $policyDeatail->annual_accrual_amount;
                $balance->save();

                $validated['status'] = 'approved';
                $leaveRequest = LeaveModel::create($validated);

                return to_route('employee.leave_requests.lists')->with('success', 'Request sent successfully.');
            }

            DB::transaction(function () use ($user,  $policy, $request, $start, $end, $validated, $days) {
    
                $policyDeatail = $policy->leaveTypes()
                ->where('leave_type_id', $validated['leave_type_id'])
                ->first();

                $leaveRequest = LeaveModel::create($validated);

                // Increment pending_approval in EmployeeLeaveBalance
                $balance = EmployeeLeaveBalance::firstOrCreate(
                    [
                        'employee_id' => auth()->user()->employeeDetails->id,
                        'leave_type_id' => $validated['leave_type_id'],
                        'year' => $start->year,
                    ],
                    ['pending_approval' => 0, 'yearly_total' => 0] // Default if new record
                );

                $balance->pending_approval += $days; 
                $balance->yearly_total = $policyDeatail->annual_accrual_amount;
                $balance->save();
            });

            return to_route('employee.leave_requests.lists')->with('success', 'Request sent successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to submit leave request.');
        }
    }

    public function checkLeaveBalance($leaveTypeId) 
    {
        $user = auth()->user();
        $leaveBalances = $user->employeeDetails->leaveBalances ?? null;

        if ($leaveBalances != null) {
            $balance = $leaveBalances->where('leave_type_id', $leaveTypeId)->first();
            return response()->json([
                'success' => true,
                'message' => 'Leave Balance found',
                'leave_type' => $balance,
                'available_balance' => isset($balance->available_now) ? number_format($balance->available_now, 2) : '',
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Leave policy not found',
        ]);
    }

    public function accrualHistory() 
    {
        $user = auth()->user();
        $employee = $user->employee->load(['leaveBalances']);
        $balances = $employee->leaveBalances()->where('year',date('Y'))->get();

        $totals = [
            'yearly_total' => $balances->sum('yearly_total'),
            'accrued' => $balances->sum('accrued'),
            'used' => $balances->sum('used'),
            'reserved' => $balances->sum('reserved'),
            'rollover' => $balances->sum('rollover'),
            'lost' => $balances->sum('lost'),
            'borrowed_last_year' => $balances->sum('borrowed_last_year'),
            'pending_approval' => $balances->sum('pending_approval'),
            'available_now' => $balances->sum('available_now') 
        ];

        return  view('employee.leaves.accrual_policy', compact('balances', 'totals'));
    }
}
