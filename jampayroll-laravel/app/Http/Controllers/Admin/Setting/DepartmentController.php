<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Helpers\InitS;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class DepartmentController extends Controller
{
    public function departmentList(Request $request)
    {
        try {
            $company_id = InitS::getCompanyId();
            $departments = Department::where('company_id', $company_id)->latest()->get();

            return view('admin.settings.departments', compact('departments'));
        } catch (\Exception $e) {
            Log::error('Error fetching department: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

   // Store new department
   public function storeDepartment(Request $request)
   {
        $request->validate([
            'department_name' => 'required|string|max:255',
        ]);

       try {
            Department::create([
                'company_id' => InitS::getCompanyId(),
                'created_by' => auth()->user()->id,
                'department_name' => $request->department_name,
            ]);

           return redirect()->back()->with('success', 'Department added successfully.');
       } catch (\Exception $e) {
           Log::error('Error storing department: ' . $e->getMessage());
           return redirect()->back()->with('error', 'Something went wrong. Please try again.');
       }
   }

   // Edit department - Show edit form
   public function editDepartment($id)
   {
       $department = Department::findOrFail($id);
       return view('admin.settings.department_form', compact('department'));
   }

   // Update department
   public function updateDepartment(Request $request, $id)
   {
       $validator = Validator::make($request->all(), [
           'department_name' => 'required|string|max:255|unique:departments,department_name,' . $id,
       ]);

       if ($validator->fails()) {
           return redirect()->back()->withErrors($validator)->withInput();
       }

       try {
           $department = Department::findOrFail($id);
           $department->update([
               'department_name' => $request->department_name,
           ]);

           return redirect()->route('settings.department')->with('success', 'Department updated successfully.');
       } catch (\Exception $e) {
           Log::error('Error updating department: ' . $e->getMessage());
           return redirect()->back()->with('error', 'Something went wrong. Please try again.');
       }
   }

    public function delete($id)
    {
        try {
            $department = Department::findOrFail($id);
            $department->delete();

            return redirect()->route('settings.department')->with('success', 'Department deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting department: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
