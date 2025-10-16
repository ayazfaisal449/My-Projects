<?php

namespace App\Http\Controllers\Employee;

use App\Models\EmployeeBank;
use Illuminate\Http\Request;
use App\Services\FileUploadService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Employee\Setting\BankInfoRequest;
use App\Http\Requests\Employee\Setting\PersonalRequest;

class SettingController extends Controller
{
    public function index() 
    {
        $user = auth()->user();
        $employee = $user->employee;
        return view('employee.settings.index', compact('user','employee'));
    }

    public function update(PersonalRequest $request) 
    {
        try {
            $user = auth()->user();
            $employee = $user->employee;
            $employee->update($request->safe()->only(['trn', 'first_name', 'last_name', 'dob', 'mobile', 'email', 'gender', 'martial_status', 'nationality', 'comment']));
            $employee->address->update($request->safe()->only(['city', 'street_address', 'post_office', 'parish_city']));

            if ($request->hasFile('profile_image')) {
                if($user->documents()->where('type', 'emp_profile')->exists()) {
                    $existenceFile = $user->documents()->where('type','emp_profile')->value('path');
                    $exploadeFile = explode('/', $existenceFile);
                    FileUploadService::delete($exploadeFile[1].'/'.$exploadeFile[2]);
                    $user->documents()->where('type','emp_profile')->delete();
                }
                $result = FileUploadService::upload($request->file('profile_image'), 'employee');
                $filePath = $result->uploaded_path.'/'.$result->uploaded_name;
                $user->documents()->create(['name' => pathinfo($result->getClientOriginalName(), PATHINFO_FILENAME), 'type'=> 'emp_profile', 'extension' => $result->getClientOriginalExtension(), 'path' => $filePath]);
            }
            return redirect()->route('employee.settings.settings')->with('success', 'Employee updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function updateBankDetails(BankInfoRequest $request) 
    {
        try {
            $validated = $request->validated();
            if (!$request->has('cheque')) {
                $validated['cheque'] = 'no';
            }
            EmployeeBank::updateOrCreate(
                ['id' => $request->input('id')],
                $validated,
            );
            return back()->with('success', 'Bank details updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }
}
