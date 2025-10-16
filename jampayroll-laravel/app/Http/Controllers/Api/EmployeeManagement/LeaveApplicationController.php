<?php

namespace App\Http\Controllers\Api\EmployeeManagement;

use App\Helpers\InitS;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\LeaveRequest as LeaveModel;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Requests\Api\LeaveManagement\LeaveRequest;
use App\Http\Resources\EmployeeManagement\LeaveTypeResource;
use App\Http\Resources\EmployeeManagement\LeaveRequestResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Http\Resources\EmployeeManagement\AccrualHistoryRescource;

class LeaveApplicationController extends Controller
{
    public function index(): AnonymousResourceCollection | LeaveRequestResource
    {
        try {
            $requests = LeaveModel::with(['leaveType'])->where('employee_id', auth()->id())->latest('id')->get();
            return LeaveRequestResource::collection($requests)
            ->additional([
                'success' => true,
                'message' => 'All requests retrieved',
            ]);
        } catch (\Exception $e) {
            return LeaveRequestResource::make(null)
                ->additional([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again later.',
                ]);
        }
    }

    public function store(LeaveRequest $request): LeaveRequestResource
    {
        try {
            $validated=$request->validated();
            $validated['user_id'] = InitS::getUserId();
            $validated['employee_id'] = auth()->id();
            $leave = LeaveModel::create($validated);

            return LeaveRequestResource::make($leave)
            ->additional([
                    'success' => true,
                    'message' => 'Request has been sent successfully.',
                ]);
        } catch (\Exception $e) {
            return LeaveRequestResource::make(null)
                ->additional([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again later.',
                ]);
        }
    }

    public function leaveTypes(): AnonymousResourceCollection | LeaveTypeResource
    {
        try {
            $leaveTypes = LeaveType::orderby('title', 'asc')->where('status','1')->get();
            return LeaveTypeResource::collection($leaveTypes)
                ->additional([
                    'success' => true,
                    'message' => 'All leave types retrieved',
                ]);
        } catch (\Exception $e) {
            return LeaveTypeResource::make(null)
                ->additional([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again later.',
                ]);
        }
    }

    public function accrualHistory(): AnonymousResourceCollection | AccrualHistoryRescource
    {

        try {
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

            return AccrualHistoryRescource::collection($balances)
                ->additional([
                    'success' => true,
                    'message' => 'All Balances retrieved',
                    'totals' => $totals
                ]);
        } catch (\Exception $e) {
            return AccrualHistoryRescource::make(null)
                ->additional([
                    'success' => false,
                    'message' => 'Something went wrong. Please try again later.',
                ]);
        }
    }
}
