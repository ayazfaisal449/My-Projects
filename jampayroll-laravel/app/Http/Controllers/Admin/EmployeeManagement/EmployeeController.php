<?php
namespace App\Http\Controllers\Admin\EmployeeManagement;

use App\Enums\RoleEnum;
use App\Exports\EmployeeTemplateExport;
use App\Helpers\InitS;
use App\Http\Controllers\Controller;
use App\Http\Requests\EmployeeRequest;
use App\Http\Requests\EmployeeUpdateRequest;
use App\Jobs\ProcessEmployeeImport;
use App\Mail\UserInviteMail;
use App\Models\AccuralPolicies;
use App\Models\Company;
use App\Models\Employee;
use App\Models\EmployeeBank;
use App\Models\EmployeeDeduction;
use App\Models\JobCarrer;
use App\Models\Location;
use App\Models\Shift;
use App\Models\Tax;
use App\Models\User;
use App\Services\FileUploadService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class EmployeeController extends Controller
{
    public function index()
    {
        $user_id = InitS::getUserId();
        $users   = User::with('employeeDetails.companyDetails')
            ->role(RoleEnum::EMPLOYEE->value)
            ->where('company_id', $user_id)
            ->latest()
            ->get();
        return view('admin.employee.dashboard', compact('users'));
    }

    public function create()
    {
        $company_id = InitS::getCompanyId();

        $company     = Company::firstWhere('id', $company_id);
        $departments = $company->departments()->where('status', 1)->get();
        $payTypes    = $company->paytypes()->where('status', 1)->get();
        $policies    = AccuralPolicies::where('company_id', $company_id)->latest('id')->get();
        $shifts      = Shift::where('company_id', $company_id)->latest('id')->get();
        $locations   = Location::where('company_id', $company_id)->get();
        $jobs        = JobCarrer::where('company_id', $company_id)->get();

        return view('admin.employee.create_emp',
            compact('departments', 'payTypes', 'policies', 'shifts', 'locations', 'jobs'));
    }

    public function store(EmployeeRequest $request)
    {
        DB::beginTransaction();
        try {
            $company_id = InitS::getUserId();
            $company    = Company::firstWhere('user_id', $company_id);

            $employeeUser = User::create([
                'company_id' => $company->user_id,
                'email'      => $request->work_email,
                'password'   => Hash::make('12345678'),
                'verify'     => $request->status == 'active' ? '1' : '0',
            ]);
            $employeeUser->assignRole(RoleEnum::EMPLOYEE->value);

            $employee = Employee::create([
                'policy_id'      => $request->policy_id,
                'user_id'        => $employeeUser->id,
                'created_by'     => auth()->user()->id,
                'trn'            => $request->trn,
                'nis_id'         => $request->nis_id,
                'first_name'     => $request->first_name,
                'last_name'      => $request->last_name,
                'dob'            => $request->dob,
                'mobile'         => $request->mobile,
                'email'          => $request->email,
                'gender'         => $request->gender,
                'martial_status' => $request->martial_status,
                'nationality'    => $request->nationality,
                'comment'        => $request->comment,
            ]);

            if ($request->hasFile('profile_photo')) {
                $result   = FileUploadService::upload($request->file('profile_photo'), 'employee');
                $filePath = $result->uploaded_path . '/' . $result->uploaded_name;
                $employeeUser->documents()->create(['name' => pathinfo($result->getClientOriginalName(), PATHINFO_FILENAME), 'type' => 'emp_profile', 'extension' => $result->getClientOriginalExtension(), 'path' => $filePath]);
            }
            if ($request->hasFile('profile_attachment')) {
                foreach ($request->file('profile_attachment') as $file) {
                    $result   = FileUploadService::upload($file, 'employee/attachments');
                    $filePath = $result->uploaded_path . '/' . $result->uploaded_name;
                    $employeeUser->documents()->create(['name' => pathinfo($result->getClientOriginalName(), PATHINFO_FILENAME), 'type' => 'emp_attachment', 'extension' => $result->getClientOriginalExtension(), 'path' => $filePath]);
                }
            }

            // 2. Store Employee Address
            $employee->address()->create([
                'city'           => $request->city,
                'street_address' => $request->street_address,
                'post_office'    => $request->post_office,
                'parish_city'    => $request->parish_city,
            ]);

            // 3. Store Employee Company Details
            $employee->companyDetails()->create([
                'emp_id'        => $request->employee_id,
                'department_id' => $request->department,
                'shift_id'      => $request->shift,
                // 'work_email' => $request->work_email,
                'location_id'   => $request->location,
                'hire_date'     => $request->hire_date,
                'job_carrer_id' => $request->job_title,
                'report_to'     => $request->report_to,
                'status'        => 'active',
                'per_day'       => $request->per_day,
                'per_week'      => $request->per_week,
                'is_contractor' => $request->has('is_contractor') ? 1 : 0,
            ]);

            // 4. Store Compensation Details
            foreach ($request->compension as $compension) {
                if (isset($compension['amount'])) {
                    $employee->compensations()->create($compension);
                }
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
                'emergency_name'     => $request->emergency_name,
                'emergency_relation' => $request->emergency_relation,
                'emergency_phone'    => $request->emergency_phone,
            ];

            if ($request->filled('emergency_name2') || $request->filled('emergency_relation2') || $request->filled('emergency_phone2')) {
                $contacts[] = [
                    'emergency_name'     => $request->emergency_name2,
                    'emergency_relation' => $request->emergency_relation2,
                    'emergency_phone'    => $request->emergency_phone2,
                ];
            }

            $employee->emergencyContacts()->createMany($contacts);

            DB::commit();
            // Redirect back with success message
            return to_route('emp.lists')->with('success', 'Employee created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function show($id)
    {
        try {

            $view       = request()->query('template') != null ? request()->query('template') : 'index';
            $id         = decrypt_id($id);
            $company_id = InitS::getCompanyId();
            $user       = User::find($id);
            $employee   = $user->employee->load(['address', 'companyDetails.shift', 'user', 'deductions', 'bank', 'leaveBalances']);
            $balances   = $employee->leaveBalances()->where('year', date('Y'))->get();
            $taxes      = Tax::where('company_id', $company_id)->orderBy('id', 'desc')->get();

            $totals = [
                'yearly_total'       => $balances->sum('yearly_total'),
                'accrued'            => $balances->sum('accrued'),
                'used'               => $balances->sum('used'),
                'reserved'           => $balances->sum('reserved'),
                'rollover'           => $balances->sum('rollover'),
                'lost'               => $balances->sum('lost'),
                'borrowed_last_year' => $balances->sum('borrowed_last_year'),
                'pending_approval'   => $balances->sum('pending_approval'),
                'available_now'      => $balances->sum('available_now'),
            ];

            return view('admin.employee.profile',
                compact('view', 'taxes', 'employee', 'user', 'balances', 'totals'));

        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function edit($id)
    {
        try {
            $id = decrypt_id($id);

            $employee    = Employee::firstWhere('id', $id);
            $company_id  = InitS::getCompanyId();
            $company     = Company::firstWhere('id', $company_id);
            $departments = $company->departments()->where('status', 1)->get();
            $employee->load(['address', 'companyDetails', 'user']);
            $payTypes  = $company->paytypes()->where('status', 1)->get();
            $policies  = AccuralPolicies::where('company_id', $company_id)->latest('id')->get();
            $shifts    = Shift::where('company_id', $company_id)->latest('id')->get();
            $locations = Location::where('company_id', $company_id)->get();
            $jobs      = JobCarrer::where('company_id', $company_id)->get();

            return view('admin.employee.edit_emp',
                compact('employee', 'departments', 'payTypes', 'policies', 'shifts', 'locations', 'jobs'));
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function update(EmployeeUpdateRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $id         = decrypt_id($id);
            $company_id = InitS::getUserId();
            $employee   = Employee::firstWhere('id', $id);
            $user       = $employee->user;

            $employee->user->update([
                'email'  => $request->email,
                'verify' => $request->status,
            ]);

            $employee->update([
                'policy_id'      => $request->policy_id,
                'trn'            => $request->trn,
                'nis_id'         => $request->nis_id,
                'first_name'     => $request->first_name,
                'last_name'      => $request->last_name,
                'dob'            => $request->dob,
                'mobile'         => $request->mobile,
                'email'          => $request->email,
                'gender'         => $request->gender,
                'martial_status' => $request->martial_status,
                'nationality'    => $request->nationality,
                'comment'        => $request->comment,
            ]);

            if ($request->hasFile('profile_photo')) {
                if ($user->documents()->where('type', 'emp_profile')->exists()) {
                    $existenceFile = $user->documents()->where('type', 'emp_profile')->value('path');
                    $exploadeFile  = explode('/', $existenceFile);
                    FileUploadService::delete($exploadeFile[1] . '/' . $exploadeFile[2]);
                    $user->documents()->where('type', 'emp_profile')->delete();
                }
                $result   = FileUploadService::upload($request->file('profile_photo'), 'employee');
                $filePath = $result->uploaded_path . '/' . $result->uploaded_name;
                $user->documents()->create(['name' => pathinfo($result->getClientOriginalName(), PATHINFO_FILENAME), 'type' => 'emp_profile', 'extension' => $result->getClientOriginalExtension(), 'path' => $filePath]);
            }
            if ($request->hasFile('profile_attachment')) {
                foreach ($request->file('profile_attachment') as $file) {
                    $result   = FileUploadService::upload($file, 'employee/attachments');
                    $filePath = $result->uploaded_path . '/' . $result->uploaded_name;
                    $user->documents()->create(['name' => pathinfo($result->getClientOriginalName(), PATHINFO_FILENAME), 'type' => 'emp_attachment', 'extension' => $result->getClientOriginalExtension(), 'path' => $filePath]);
                }
            }

            // 2. Store Employee Address
            $employee->address()->update([
                'city'           => $request->city,
                'street_address' => $request->street_address,
                'post_office'    => $request->post_office,
                'parish_city'    => $request->parish_city,
            ]);

            // 3. Store Employee Company Details
            $employee->companyDetails()->update([
                'department_id' => $request->department,
                'emp_id'        => $request->employee_id,
                'shift_id'      => $request->shift,
                'location_id'   => $request->location,
                'hire_date'     => $request->hire_date,
                'job_carrer_id' => $request->job_title,
                'report_to'     => $request->report_to,
                'status'        => 'active',
                'per_day'       => $request->per_day,
                'per_week'      => $request->per_week,
                'is_contractor' => $request->has('is_contractor') ? 1 : 0,
            ]);

            // 4. Store Compensation Details
            $employee->compensations()->delete();
            foreach ($request->compension as $compension) {
                if (isset($compension['amount'])) {
                    $employee->compensations()->create($compension);
                }
            }

            // 5. Store Deductions
            // $employee->deduction()->update([
            //     'deduction_type' => $request->deduction_type,
            //     'deduction_name' => $request->deduction_name,
            //     'deduction_amount' => $request->deduction_amount,
            //     'deduction_threshold' => $request->deduction_threshold,
            // ]);

            // 6. Store Taxes
            // $employee->tax()->update([
            //     'tax_type' => $request->tax_type,
            //     'tax_name' => $request->tax_name,
            //     'tax_amount' => $request->tax_amount,
            //     'tax_threshold' => $request->tax_threshold,
            // ]);

            // 7. Store Emergency Contacts
            $contacts = [];

            $contacts[] = [
                'id'                 => $request->emergency_id,
                'emergency_name'     => $request->emergency_name,
                'emergency_relation' => $request->emergency_relation,
                'emergency_phone'    => $request->emergency_phone,
            ];

            if ($request->filled('emergency_name2') || $request->filled('emergency_relation2') || $request->filled('emergency_phone2')) {
                $contacts[] = [
                    'id'                 => $request->emergency_id2,
                    'emergency_name'     => $request->emergency_name2,
                    'emergency_relation' => $request->emergency_relation2,
                    'emergency_phone'    => $request->emergency_phone2,
                ];
            } else {
                $contacts[] = [
                    'id'                 => $request->emergency_id2,
                    'emergency_name'     => null,
                    'emergency_relation' => null,
                    'emergency_phone'    => null,
                ];
            }

            foreach ($contacts as $contact) {
                $employee->emergencyContacts()->where('id', $contact['id'])->update($contact);
            }

            DB::commit();
            // Redirect back with success message
            return to_route('emp.lists')->with('success', 'Employee updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function destroy($id)
    {
        try {
            $id       = decrypt_id($id);
            $user     = User::findOrFail($id);
            $employee = $user->employee;
            if ($employee->documents) {
                foreach ($employee->documents as $document) {
                    if ($document->type == 'emp_attachment') {
                        $existenceFile = $document->path;
                        $exploadeFile  = explode('/', $existenceFile);
                        FileUploadService::delete($exploadeFile[1] . '/' . $exploadeFile[2] . '/' . $exploadeFile[3]);
                    }

                    if ($document->type == 'emp_profile') {
                        $existenceFile = $document->path;
                        $exploadeFile  = explode('/', $existenceFile);
                        FileUploadService::delete($exploadeFile[1] . '/' . $exploadeFile[2]);
                    }
                }
            }
            $employee->documents()->delete();
            $user->delete();
            return redirect()->back()->with('success', 'Employee deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function sendPortalInvite(Request $request)
    {
        try {
            $user_id  = decrypt_id($request->input('user_id'));
            $user     = User::find($user_id);
            $password = Str::random(8);
            $user->update([
                'verify'   => '1',
                'password' => Hash::make($password),
            ]);
            Mail::to($user->email)->send(new UserInviteMail($user, $password));
            return redirect()->back()->with('success', 'Portal invite sent successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function download($path)
    {
        try {
            return FileUploadService::download($path);
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function updateBankDetails(Request $request)
    {
        $request->merge(['employee_id' => decrypt_id($request->input('employee_id'))]);
        $validated = $request->validate([
            'account_holder_name' => ['required', 'string', 'min:3', 'max:100', 'regex:/^[a-zA-Z\s]+$/'],
            'account_number'      => ['required', 'digits_between:8,20'],
            'bank_name'           => ['required', 'string', 'min:3', 'max:100'],
            'branch'              => ['required', 'string', 'min:2', 'max:100'],
            'bank_code'           => ['required', 'alpha_num', 'min:3', 'max:10'],
            'account_type'        => ['required'],
            'employee_id'         => ['required'],
        ]);
        try {
            EmployeeBank::updateOrCreate(
                ['id' => decrypt_id($request->input('id'))],
                $validated
            );
            return back()->with('success', 'Bank details updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again later.');
        }
    }

    public function removeAttachment(Request $request, $id)
    {
        try {
            $userId        = $request->input('user_id');
            $user          = User::find($userId);
            $existenceFile = $user->documents()->where('id', $id)->value('path');
            $exploadeFile  = explode('/', $existenceFile);
            FileUploadService::delete($exploadeFile[1] . '/' . $exploadeFile[2] . '/' . $exploadeFile[3]);
            $user->documents()->where('id', $id)->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false]);
        }
    }

    public function autoCalculateHours(Request $request)
    {
        try {

            $shiftId = $request->input('shift_id');
            $shift   = Shift::find($shiftId);

            $shiftStart = Carbon::parse($shift->shift_start);
            $shiftEnd   = Carbon::parse($shift->shift_end);
            $breakStart = Carbon::parse($shift->break_start);
            $breakEnd   = Carbon::parse($shift->break_end);

            $totalShiftMinutes = $shiftEnd->diffInMinutes($shiftStart);
            $totalBreakMinutes = $breakEnd->diffInMinutes($breakStart);

            $workingMinutesPerDay = $totalShiftMinutes - $totalBreakMinutes;
            $hours                = floor($workingMinutesPerDay / 60);

            // Example: 5 working days (Mon to Fri)
            $workingDaysInWeek = 5;

            $totalWeeklyMinutes = $workingMinutesPerDay * $workingDaysInWeek;

            $weeklyHours   = floor($totalWeeklyMinutes / 60);
            $weeklyMinutes = $totalWeeklyMinutes % 60;

            return response()->json(['hours' => @abs($hours), 'weeklyHours' => @abs($weeklyHours)]);
        } catch (\Excepiotn $e) {
            return response()->json('Error');
        }
    }

    public function attachDeduction(Request $request, $empId)
    {
        $request->validate([
            'deduction_type'     => 'required|string|in:Pre-Tax,Post-Tax',
            'deduction_name'     => 'required|string|max:255',
            'amount'             => 'required|numeric',
            'amount_currency'    => 'required|string',
            'threshold'          => 'required|numeric',
            'threshold_currency' => 'required|string',
            'frequency'          => 'required|string|max:255',
            'start_date'         => 'required|date',
            'end_date'           => 'required|date',
        ]);

        try {
            $deduction = EmployeeDeduction::create([
                'employee_id'        => $empId,
                'deduction_type'     => $request->deduction_type,
                'deducation_name'    => $request->deduction_name,
                'amount'             => $request->amount,
                'amount_currency'    => $request->amount_currency,
                'threshold'          => $request->threshold,
                'threshold_currency' => $request->threshold_currency,
                'frequency'          => $request->frequency,
                'start_date'         => $request->start_date,
                'end_date'           => $request->end_date,
            ]);
            return redirect()->back()->with('success', 'Deduction added successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function editAttachDeduction(Request $request, $id)
    {
        $request->validate([
            'deduction_type'     => 'required|string|in:Pre-Tax,Post-Tax',
            'deduction_name'     => 'required|string|max:255',
            'amount'             => 'required|numeric',
            'amount_currency'    => 'required|string',
            'threshold'          => 'required|numeric',
            'threshold_currency' => 'required|string',
            'frequency'          => 'required|string|max:255',
            'start_date'         => 'required|date',
            'end_date'           => 'required|date',
        ]);

        try {
            $deduction = EmployeeDeduction::findOrFail($id);
            $deduction->update([
                'deduction_type'     => $request->deduction_type,
                'deduction_name'     => $request->deduction_name,
                'amount'             => $request->amount,
                'amount_currency'    => $request->amount_currency,
                'threshold'          => $request->threshold,
                'threshold_currency' => $request->threshold_currency,
                'frequency'          => $request->frequency,
                'start_date'         => $request->start_date,
                'end_date'           => $request->end_date,
            ]);

            return redirect()->back()->with('success', 'Deduction updated successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function deleteDeduction($id)
    {
        try {
            $location = EmployeeDeduction::findOrFail($id);
            $location->delete();

            return redirect()->back()->with('success', 'Deduction deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function deductionStatusUpdate(Request $request)
    {
        try {
            $deduction         = EmployeeDeduction::findOrFail($request->id);
            $deduction->status = ! $deduction->status;
            $deduction->save();

            return response()->json(['success' => true, 'status' => $deduction->status]);
        } catch (\Exception $e) {
            Log::error('Error Deduction status: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Something went wrong!']);
        }
    }

    public function exportTemplate()
    {
        return Excel::download(new EmployeeTemplateExport(), 'employee_import_template.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:xlsx,xls,csv',
        ]);

        try {
            // Generate unique import ID for tracking
            $importId = Str::uuid()->toString();

            // Ensure the temp/imports directory exists
            Storage::makeDirectory('temp/imports');

            // Store the uploaded file temporarily
            $file     = $request->file('csv_file');
            $fileName = $importId . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('temp/imports', $fileName);

            // Log file storage information for debugging
            Log::info("File stored at: {$filePath}");
            Log::info("File exists after storage: " . (Storage::exists($filePath) ? 'true' : 'false'));

            // Initialize import status
            Cache::put("import_status_{$importId}", [
                'status'     => 'queued',
                'message'    => 'Import queued for processing',
                'created_at' => now(),
            ], 3600); // Cache for 1 hour

            // Dispatch the job to queue
            ProcessEmployeeImport::dispatch(
                $filePath,
                Auth::id(),
                InitS::getCompanyId(),
                $importId
            );

            return response()->json([
                'success'   => true,
                'message'   => 'Import has been queued for processing. You will be notified when complete.',
                'import_id' => $importId,
            ]);

        } catch (\Exception $e) {
            Log::error('Employee import queue failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to queue import: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Check import status
     */
    public function importStatus(Request $request)
    {
        $importId = $request->get('import_id');

        if (! $importId) {
            return response()->json([
                'success' => false,
                'message' => 'Import ID is required',
            ], 400);
        }

        $status = Cache::get("import_status_{$importId}");

        if (! $status) {
            return response()->json([
                'success' => false,
                'message' => 'Import not found or expired',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'status'  => $status,
        ]);
    }
}
