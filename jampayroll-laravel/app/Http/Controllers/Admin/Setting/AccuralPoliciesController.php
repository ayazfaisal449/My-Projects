<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Helpers\InitS;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use App\Models\AccuralPolicies;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\AccuralPolicyLeaveType;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\AccuralPoliciesRequest;

class AccuralPoliciesController extends Controller
{
    public function accrualPolicieslList()
    {
        try {

            $company_id = InitS::getCompanyId();
            $accrualPolicies = AccuralPolicies::with('updatedByUser')->where('company_id', $company_id)->get();

            return view("admin.settings.accural", compact('accrualPolicies'));
        } catch (\Exception $e) {
            Log::error('Error Accrual Policies lList : ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function accrualPoliciesAdd(Request $request)
    {
        try {
            $policy = $selectedLeaveType = null;
            $policyId = $request->query('policy_id') != null ? decrypt_id($request->query('policy_id')) : null;
            if (decrypt_id(request()->query('policy')) == 'show' && ($policyId != null && $policyId > 0)) {
                $policy = AccuralPolicies::find($policyId);
                $selectedLeaveType = isset($policy) ? $policy->leaveTypes()->pluck('leave_type_id')->toArray() : [];
            }
            $leaveTypes = LeaveType::where('company_id', InitS::getCompanyId())->get();
            return view("admin.settings.accural_create", compact('leaveTypes', 'policy', 'selectedLeaveType'));
        } catch (\Exception $e) {
            Log::error('Error Accrual Policies Add : ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function storeAccrualPolicies(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'years_of_experience' => 'required|string',
        ]);
        try {
            $policy = DB::transaction(function () use($request){
                // Save location
                $policy = AccuralPolicies::create([
                    'company_id' => InitS::getCompanyId(),
                    'created_by' => auth()->user()->id,
                    'updated_by' => auth()->user()->id,
                    'policy_name' => $request->name,
                    'description' => $request->description,
                    'year_of_experience' => $request->years_of_experience,
                ]);
                foreach ($request->leave_type as $key) {
                    $policy->leaveTypes()->create([
                        'leave_type_id' => $key,
                    ]);
                }

                return $policy;
            });
            return to_route('settings.accrual_policies.add',['policy'=>encrypt_id('show'),'policy_id'=>encrypt_id($policy->id)]);
        } catch (\Exception $e) {
            return response()->json(['success' => false,'error' => $e->getMessage()]);
        }
    }

    public function storeAccrualPolicyDetail(Request $request, $id) 
    {
        try {
            $id = decrypt_id($id);
            $policy = AccuralPolicyLeaveType::firstWhere('id', $id);
            $policy->update([
                'is_enabled' => $request->has('is_enabled') ? $request->get('is_enabled') : null,
                'auto_approve_requests' => $request->has('auto_approve_requests') ? $request->input('auto_approve_requests') : null,
                'auto_accrual_enabled' => $request->has('auto_accrual_enabled') ? $request->input('auto_accrual_enabled') : null,
                'annual_accrual_amount' => $request->input('annual_accrual_amount'),
                'annual_accrual_unit' => $request->input('annual_accrual_unit'),
                'accrual_start_condition' => $request->input('accrual_start_condition'),
                'accrual_condition_val' => $request->input('accrual_condition_val'),
                'carry_negative_as_borrowed' => $request->has('carry_negative_as_borrowed') ? $request->input('carry_negative_as_borrowed') : null,
                'is_rollover_allowed' => $request->has('is_rollover_allowed') ? $request->input('is_rollover_allowed') : null,
                'rollover_amount' => $request->input('rollover_amount'),
                'rollover_unit' => $request->input('rollover_unit'),
                'rollover_expiry_enabled' => $request->has('rollover_expiry_enabled') ? $request->input('rollover_expiry_enabled') : null,
                'rollover_expiry' => $request->input('rollover_expiry'),
                'rollover_expiry_date' => $request->input('rollover_expiry_date'),
                'has_accrual_cap' => $request->has('has_accrual_cap') ? $request->input('has_accrual_cap') : null,
                'accrual_cap_amount' => $request->input('accrual_cap_amount'),
                'accrual_cap_unit' => $request->input('accrual_cap_unit'),
            ]);
        return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false,'error' => $e->getMessage()]);
        }
    }

    public function editAccrualPolicies(Request $request)
    {
        $policy = $selectedLeaveType = null;
        $policyId = $request->query('policy_id') != null ? decrypt_id($request->query('policy_id')) : null;
        if (decrypt_id(request()->query('policy')) == 'show' && ($policyId != null && $policyId > 0)) {
            $policy = AccuralPolicies::find($policyId);
            $selectedLeaveType = isset($policy) ? $policy->leaveTypes()->pluck('leave_type_id')->toArray() : [];
        }
        $leaveTypes = LeaveType::where('company_id', InitS::getCompanyId())->get();
        return view('admin.settings.accural_edit', compact('policy', 'selectedLeaveType','leaveTypes'));
    }

    public function updateAccrualPolicies(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'required|string',
            'years_of_experience' => 'required|string',
        ]);
        
        try {
            $policy = DB::transaction(function () use($request, $id){
                $policy = AccuralPolicies::findOrFail($id);
                $policy->update([
                    'policy_name' => $request->name,
                    'description' => $request->description,
                    'year_of_experience' => $request->years_of_experience,
                    'updated_by' => auth()->user()->id,
                ]);

                $currentLeaveTypes = $policy->leaveTypes()->pluck('leave_type_id')->toArray();
                
                // Determine changes
                $newLeaveTypes = $request->leave_type ?? [];
                $leaveTypesToAdd = array_diff($newLeaveTypes, $currentLeaveTypes);
                $leaveTypesToRemove = array_diff($currentLeaveTypes, $newLeaveTypes);

                // Add new leave types
                foreach ($leaveTypesToAdd as $leaveTypeId) {
                    $policy->leaveTypes()->create([
                        'leave_type_id' => $leaveTypeId,
                    ]);
                }

                // Remove deselected leave types
                if (!empty($leaveTypesToRemove)) {
                    $policy->leaveTypes()->whereIn('leave_type_id', $leaveTypesToRemove)->delete();
                }

                return $policy;
            });
            return back()->with('success', 'Accrual policies updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function accrualPoliciesView($id)
    {
        $id = decrypt_id($id);
        $accrualPolicy = AccuralPolicies::findOrFail($id);
        return view('admin.settings.accural_view', compact('accrualPolicy'));
    }
    public function deleteAccrualPolicies($id)
    {
        try {
            $leave_type = AccuralPolicies::findOrFail($id);
            $leave_type->delete();

            return redirect()->route('settings.accrual_policies')->with('success', 'Accrual policies deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error delete Accrual Policies Add : ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
