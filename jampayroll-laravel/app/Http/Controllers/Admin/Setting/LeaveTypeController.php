<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Helpers\InitS;
use App\Models\Company;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class LeaveTypeController extends Controller
{
    public function leaveTypelList() {
        try {
            $company_id = InitS::getCompanyId();
            $leaveTypes = LeaveType::where('company_id', $company_id)->latest()->get();
            return view("admin.settings.leave_type", compact('leaveTypes'));
        } catch (\Exception $e) {
            Log::error('leave Type List error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function storeLeaveType(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'leave_type' => 'required|string|in:paid,unpaid',
            'status' => 'required|integer|in:0,1'
        ]);
        try {
            $company_id = InitS::getCompanyId();
            $company = Company::findOrFail($company_id);
            $company->leaveTypes()->create([
                'created_by' => auth()->user()->id,
                'title' => $request->input('title'),
                'leave_type' => $request->input('leave_type'),
                'status' => $request->input('status')
            ]);
            return redirect()->route('settings.leave_type')->with('success', 'Leave Type created successfully.');
        } catch (\Exception $e) {
            Log::error('Error Storing Leave Type: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }


    public function editLeaveType($id)
    {
        $leaveTypes = LeaveType::findOrFail($id);
        return view('settings.location.form', compact('leaveTypes'));
    }

    public function updateLeaveType(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'leave_type' => 'required|string|in:paid,unpaid',
            'status' => 'required|integer|in:0,1'
        ]);

        try {
            $leaveTypes = LeaveType::findOrFail($id);
            $leaveTypes->update([
                'title' => $request->input('title'),
                'leave_type' => $request->input('leave_type'),
                'status' => $request->input('status'),
            ]);

            return redirect()->route('settings.leave_type')->with('success', 'Leave Type updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error Update Leave Type: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function deleteLeaveType($id)
    {
        try {
            $leaveTypes = LeaveType::findOrFail($id);
            $leaveTypes->delete();

            return redirect()->route('settings.leave_type')->with('success', 'Leave Type deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting LeaveType: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

}
