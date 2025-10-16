<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Shift;
use App\Enums\RoleEnum;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Location;
use App\Models\JobCarrer;
use App\Models\EmployeeTax;
use App\Models\EmployeeTaxe;
use Illuminate\Http\Request;
use App\Models\CompanySalary;
use App\Models\EmployeeAddress;
use App\Models\EmployeeDeduction;
use Illuminate\Support\Facades\DB;
use App\Services\FileUploadService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\EmployeeCompanyDetail;
use App\Http\Requests\EmployeeRequest;
use App\Models\EmployeeEmergencyContact;
use App\Http\Requests\SalaryStoreRequest;
use App\Models\EmployeeCompensationDetails;
use App\Http\Requests\EmployeeSalaryRequest;

class EmployeeController extends Controller
{
    public function employeeModel($company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id); // Fetch the company details
            return view('admin.employee.addmodal', compact('company_id', 'company'));
        } catch (\Exception $e) {
            \Log::error('Listing Employee Model error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function employeeList($company_id)
    {
        $company_id = decrypt_id($company_id);

        $company = Company::find($company_id); 
        if (!$company) {
            return redirect()->back()->with('error', 'Company not found');
        }
        $departments = $company->departments()->where('status', 1)->get();
        $payTypes = $company->paytypes()->where('status', 1)->get();
        $shifts = Shift::where('company_id', $company_id)->latest('id')->get(); 
        $locations = Location::where('company_id',$company_id)->get();
        $jobs = JobCarrer::where('company_id',$company_id)->get();

        return view('admin.employee.create', 
        compact('company_id', 'company', 'departments', 'payTypes', 'shifts', 'locations', 'jobs'));
    }

    public function storeEmployee(EmployeeRequest $request, $company_id)
    {
        DB::beginTransaction();
        try {
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id);
            $employeeUser = User::create([
                'company_id' => $company->user_id,
                'email' => $request->work_email,
                'password' => Hash::make('12345678'),
                'verify' => $request->status == 'active' ? '1' : '0'
            ]);
            $employeeUser->assignRole(RoleEnum::EMPLOYEE->value);

            $employee = Employee::create([
                'user_id' => $employeeUser->id,
                'created_by' => auth()->user()->id,
                'trn' => $request->trn,
                'nis_id' => $request->nis_id,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'dob' => $request->dob,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'gender' => $request->gender,
                'martial_status' => $request->martial_status,
                'nationality' => $request->nationality,
                'comment' => $request->comment,
            ]);

            if ($request->hasFile('profile_photo')) {
                $result = FileUploadService::upload($request->file('profile_photo'), 'employee');
                $filePath = $result->uploaded_path.'/'.$result->uploaded_name;
                $employeeUser->documents()->create(['name' => pathinfo($result->getClientOriginalName(), PATHINFO_FILENAME), 'type'=> 'emp_profile', 'extension' => $result->getClientOriginalExtension(), 'path' => $filePath]);
            }
            if ($request->hasFile('profile_attachment')) {
                foreach ($request->file('profile_attachment') as $file) {
                    $result = FileUploadService::upload($file, 'employee/attachments');
                    $filePath = $result->uploaded_path.'/'.$result->uploaded_name;
                    $employeeUser->documents()->create(['name' => pathinfo($result->getClientOriginalName(), PATHINFO_FILENAME), 'type'=> 'emp_attachment', 'extension' => $result->getClientOriginalExtension(), 'path' => $filePath]);
                }
            }

            // 2. Store Employee Address
            $employee->address()->create([
                'city' => $request->city,
                'street_address' => $request->street_address,
                'post_office' => $request->post_office,
                'parish_city' => $request->parish_city,
            ]);
            
            // 3. Store Employee Company Details
            $employee->companyDetails()->create([
                'department_id' => $request->department,
                'emp_id' => $request->employee_id,
                'shift_id' => $request->shift,
                // 'work_email' => $request->work_email,
                'location_id' => $request->location,
                'hire_date' => $request->hire_date,
                'job_carrer_id' => $request->job_title,
                'report_to' => $request->report_to,
                'status' => 'active',
                'per_day' => $request->per_day,
                'per_week' => $request->per_week,
                'is_contractor' => $request->has('is_contractor') ? 1 : 0,
            ]);

            // 4. Store Compensation Details
            foreach ($request->compension as $compension) {
                $employee->compensations()->create($compension);
            }

            // 5. Store Deductions
            // $employee->deduction()->create([
            //     'deduction_type' => $request->deduction_type,
            //     'deduction_name' => $request->deduction_name,
            //     'deduction_amount' => $request->deduction_amount,
            //     'deduction_threshold' => $request->deduction_threshold,
            // ]);

            // 6. Store Taxes
            // $employee->tax()->create([
            //     'tax_type' => $request->tax_type,
            //     'tax_name' => $request->tax_name,
            //     'tax_amount' => $request->tax_amount,
            //     'tax_threshold' => $request->tax_threshold,
            // ]);

            // 7. Store Emergency Contacts
            $contacts = [];

            $contacts[] = [
                'emergency_name' => $request->emergency_name,
                'emergency_relation' => $request->emergency_relation,
                'emergency_phone' => $request->emergency_phone,
            ];

            if ($request->filled('emergency_name2') || $request->filled('emergency_relation2') || $request->filled('emergency_phone2')) {
                $contacts[] = [
                    'emergency_name' => $request->emergency_name2,
                    'emergency_relation' => $request->emergency_relation2,
                    'emergency_phone' => $request->emergency_phone2,
                ];
            }

            $employee->emergencyContacts()->createMany($contacts);

            DB::commit();
            // Redirect back with success message
            return redirect()->route('salaryhistory', ['company_id' => encrypt_id($company_id)])
            ->with('success', 'Employee Details added successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function employeeSalary()
    {
        return view('admin.todo.add_salary_history');
    }

    public function salaryStore(SalaryStoreRequest $request, $company_id)
    {
        DB::beginTransaction();
        try {
            $company_id = decrypt_id($company_id);
            $company = Company::where('id', $company_id);
            $companyExists = $company->exists();

            if (!$companyExists) {
                return response()->json(['error' => 'Invalid company_id. No matching record in employees table.'], 400);
            }

            $companySalary = $company->first()->companySalary()->create([
                'created_by' => auth()->user()->id,
                'salary_period' => $request->salary_period,
                'salary_from' => $request->salary_from,
                'salary_to' => $request->salary_to,
            ]);

            $companySalary->salaryAmounts()->createMany($request->salaryHistory);
            DB::commit();

            // Redirect back with success message
            return redirect()->route('todo.step4',encrypt_id($company->first()->id))->with('success', 'Employee Details added successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
