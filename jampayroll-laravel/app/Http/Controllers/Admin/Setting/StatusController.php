<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Models\Tax;
use App\Models\Shift;
use App\Models\PayType;
use App\Models\EmployeeLeaveType;
use App\Models\Deducation;
use App\Models\Department;
use App\Models\PaySchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class StatusController extends Controller
{
    public function shiftStatus(Request $request)
    {
        try {
            $shift = Shift::findOrFail($request->id);
            $shift->status = !$shift->status;
            $shift->save();

            return response()->json(['success' => true, 'status' => $shift->status]);
        } catch (\Exception $e) {
            Log::error('Error ShiftType status: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Something went wrong!']);
        }
    }

    //Paytypes Status Active\InActive
    public function paytypeStatus(Request $request)
    {
        try {
            $paytype = PayType::findOrFail($request->id);

            $paytype->status = !$paytype->status;
            $paytype->save();

            return response()->json(['success' => true, 'status' => $paytype->status]);
        } catch (\Exception $e) {
            Log::error('Error PayType status: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Something went wrong!']);
        }
    }

    public function payrollStatus(Request $request)
    {
        try {
            $PaySchedule = PaySchedule::findOrFail($request->id);
            $PaySchedule->update([
            'status' => $PaySchedule->status == 1 ? '0' : '1',
            ]);

            return response()->json(['success' => true, 'status' => $PaySchedule->status]);
        } catch (\Exception $e) {
            Log::error('Error PaySchedule status: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Something went wrong!']);
        }
    }

    public function departmentStatus(Request $request)
    {
        try {
            $department = Department::findOrFail($request->id);
            $department->status = !$department->status;
            $department->save();

            return response()->json(['success' => true, 'status' => $department->status]);
        } catch (\Exception $e) {
            Log::error('Error Department status: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Something went wrong!']);
        }
    }

    public function deductionStatus(Request $request)
    {
        try {
            $deduction = Deducation::findOrFail($request->id);
            $deduction->status = !$deduction->status;
            $deduction->save();

            return response()->json(['success' => true, 'status' => $deduction->status]);
        } catch (\Exception $e) {
            Log::error('Error Deduction status: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Something went wrong!']);
        }
    }

    public function taxStatus(Request $request)
    {
        try {
            $tax = Tax::findOrFail($request->id);
            $tax->status = !$tax->status;
            $tax->save();

            return response()->json(['success' => true, 'status' => $tax->status]);
        } catch (\Exception $e) {
            Log::error('Error Tax status: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Something went wrong!']);
        }
    }
}
