<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Tax;
use App\Models\Shift;
use App\Helpers\InitS;
use App\Models\Company;
use App\Models\PayType;
use App\Models\Location;
use App\Models\JobCarrer;
use App\Models\Deducation;
use App\Models\Department;
use App\Models\PaySchedule;
use Illuminate\Http\Request;
use App\Http\Requests\JobRequest;
use App\Http\Requests\TaxRequest;
use App\Http\Requests\ShiftRequest;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\PayTypeRequest;
use App\Http\Requests\LocationRequest;
use App\Http\Requests\DeductionRequest;
use App\Http\Requests\DepartmentRequest;
use App\Http\Requests\PayScheduleRequest;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\Setting\CompanyUpdateRequest;

class CompanyController extends Controller
{
    // Function for settingDetails
    public function settingDetails()
    {
        try {
            $company_id = InitS::getCompanyId();

            if (!$company_id) {
                return redirect()->back()->with('error', 'Company ID not found.');
            }

            $company = Company::where('id', $company_id)->first();
            return view('admin.settings.index', compact('company'));
        } catch (\Exception $e) {
            Log::error('update setting Details error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Company not found.');
        }
    }

    // Function for updateDetails
    public function updateDetails(CompanyUpdateRequest $request)
    {
        try {
            $company = Company::with('user')->first();
            $company->update($request->validated());
            // Update the email in the associated user model
            $company->user()->update(['email' => $request->input('email')]);
            return redirect()->back()->with('success', 'Company details has been updated successfully.');
        } catch (\Exception $e) {
            Log::error('update Company Details  error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function for welcomeCompany
    public function welcomeCompany($company_id)
    {
        try {
            return view('admin.welcome', compact('company_id'));
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Welcome Company error: ' . $e->getMessage());

            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function for welcomeCompany
    public function listingLocation($company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $locations = Location::where('company_id', $company_id)->get();
            return view('admin.questionnaire.location', compact('company_id', 'locations'));
        } catch (\Exception $e) {
            Log::error('Listing Location error: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    // StoreLocation
    public function storeLocation(LocationRequest $request)
    {
        try {
            $company = Company::findOrFail($request->company_id);
            //Loop through each location and save as separate records
            foreach ($request->locations as $location) {
                $company->locations()->updateOrCreate(
                    ['id' => $location['id']],
                    [
                        'created_by' => auth()->user()->id,
                        'location_name' => $location['location_name'],
                        'location_address' => $location['location_address'],
                    ]
                );
            }
            return redirect()->route('department', ['company_id' => encrypt_id($request->company_id)])->with('success', 'Locations added successfully.');
        } catch (\Exception $e) {
            Log::error('Store Location error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function listingDepartment($company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $departments = Department::where('company_id', $company_id)->get();
            return view('admin.questionnaire.department', compact('company_id', 'departments'));
        } catch (\Exception $e) {
            Log::error('Listing Department error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function for storeDepartment
    public function storeDepartment(DepartmentRequest $request, $company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id);
            //Loop through each department and save as separate records
            foreach ($request->departments as $department) {
                $company->departments()->updateOrCreate(
                    ['id' => $department['id']],
                    [
                        'created_by' => auth()->user()->id,
                        'department_name' => $department['department_name'],
                    ]
                );
            }
            // Redirect back with success message
            return redirect()->route('job', ['company_id' => encrypt_id($company_id)])->with('success', 'Departments added successfully.');
        } catch (\Exception $e) {
            Log::error('Departments Location error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function for listingJob
    public function listingJob($company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $jobs = JobCarrer::where('company_id', $company_id)->get();
            return view('admin.questionnaire.jobs', compact('company_id', 'jobs'));
        } catch (\Exception $e) {
            Log::error('Listing job error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function for storeJob
    public function storeJob(JobRequest $request, $company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id);
            foreach ($request->jobs as $job) {
                $company->jobsCarer()->updateOrCreate(
                    ['id' => $job['id']],
                    [
                        'created_by' => auth()->user()->id,
                        'job_title' => $job['job_title'],
                    ]
                );
            }
            // Redirect back with success message
            return redirect()->route('todo', ['company_id' => encrypt_id($company_id)])->with('success', 'jobs added successfully.');
        } catch (\Exception $e) {
            Log::error('Job Location error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function for todoStep1
    public function todoStep1($company_id)
    {
        try {
            $view = 'step-1';
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id);
            return view('admin.todo.index', compact('company', 'company_id', 'view'));
        } catch (\Exception $e) {
            Log::error('Welcome todo error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function for companyDetails
    public function companyDetails($company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $company = Company::with(['locations:id,company_id,location_name,location_address', 'departments:id,company_id,department_name'])
            ->findOrFail($company_id);
            if (!$company) 
            abort(404, 'Company not found');
            
            return view('admin.company.details', compact('company'));
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function for listingPayTypes
    public function listingPayTypes($company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $payTypes = PayType::whereNull('company_id')->pluck('pay_type')->toArray();
            $selectedPayTypes = PayType::where('company_id', $company_id)->pluck('pay_type')->toArray();
            
            $uniquePayTypes = array_unique(array_merge($payTypes, $selectedPayTypes));
            return view('admin.questionnaire.paytypes', compact('company_id','selectedPayTypes','payTypes','uniquePayTypes'));
        } catch (\Exception $e) {
            Log::error('Listing Paytypes error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function For Store PayType
    public function storePayType(PayTypeRequest $request, $company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id);

            if($company->payTypes()->exists()) {
                $company->payTypes()->delete();
            }

            foreach ($request->pay_types as $pay) {
                $company->payTypes()->create([
                    'created_by' => auth()->user()->id, 
                    'pay_type' => $pay
                ]);
            }

            return redirect()->route('shifts', ['company_id' => encrypt_id($company_id)])->with('success', 'jobs added successfully.');
        } catch (\Exception $e) {
            Log::error('Job Location error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function payrollDetails
    public function payrollDetails($company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $company = Company::with(['paytypes:id,company_id,pay_type', 'shifts:id,company_id,title,shift_start,shift_end,break_start,break_end'])
            ->findOrFail($company_id);
    
            if (!$company) 
            abort(404, 'Company not found');
    
            return view('admin.payrolls.details', compact('company'));
        } catch (\Exception $e) {
            Log::error('Job Location error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function listingShift
    public function listingShift($company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $shifts = Shift::where('company_id', $company_id)->get();
            return view('admin.questionnaire.shifts', compact('company_id', 'shifts'));
        } catch (\Exception $e) {
            Log::error('Listing Shifts error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function Paytype
    public function storeShift(ShiftRequest $request, $company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id);
            // Insert each shift separately
            foreach ($request->shifts as $shift) {
                $company->shifts()->updateOrCreate(
                    ['id' => $shift['id']],
                    [
                        'created_by' => auth()->user()->id, 
                        'title' => $shift['title'],
                        'shift_start' => $shift['shift_start'],
                        'shift_end' => $shift['shift_end'],
                        'break_start' => $shift['break_start'],
                        'break_end' => $shift['break_end'],
                    ]
                );
            }

            // Redirect back with success message
            return redirect()->route('todo.step2', ['company_id' => encrypt_id($company_id)])->with('success', 'Shifts added successfully.');
        } catch (\Exception $e) {
            Log::error('Job Location error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function todoStep2
    public function todoStep2($company_id)
    {
        try {
            $view = 'step-2';
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id);
            return view('admin.todo.index', compact('company', 'company_id', 'view'));
        } catch (\Exception $e) {
            Log::error('Welcome todo error: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function listingDeduction
    public function listingDeduction($company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $deductions = Deducation::where('company_id', $company_id)->get();
            return view('admin.todo.deduction', compact('company_id', 'deductions'));
        } catch (\Exception $e) {
            Log::error('Listing Deduction error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function storeDeduction
    public function storeDeduction(DeductionRequest $request, $company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id);
            foreach ($request->deductions as $deduction) {
                  $company->deductions()->updateOrCreate(
                    ['id' => $deduction['id']],
                    [
                        'created_by' => auth()->user()->id,
                        'deducation_name' => $deduction['deducation_name'],
                        'amount' => $deduction['amount'],
                        'amount_currency' => $deduction['amount_currency'],
                        'threshold' => $deduction['threshold'],
                        'threshold_currency' => $deduction['threshold_currency'],
                        'frequency' => $deduction['frequency'],
                        'start_date' => $deduction['start_date'],
                        'end_date' => $deduction['end_date'] ?? null,
                        'deduction_type' => $deduction['deduction_type'],
                    ]
                );
            }
            return redirect()->route('taxes', ['company_id' => encrypt_id($company_id)])->with('success', 'Deductions added successfully.');
        } catch (\Exception $e) {
            Log::error('Deduction error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function deductionTaxes
    public function deductionTaxes($company_id)
    {
        try {
            $payTypeRecord = PayType::first();
            $shift = Shift::first();
            $payTypes = json_decode($payTypeRecord->pay_type, true);

            if (!$payTypes) {
                abort(404, 'Pay types not found');
            }
            return view('admin.todo.deduction_and_taxes', compact('payTypes', 'shift'));
        } catch (\Exception $e) {
            Log::error('Error fetching payroll details: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function listingTax
    public function listingTax($company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $taxes = Tax::where('company_id', $company_id)->get();
            return view('admin.todo.taxes', compact('company_id', 'taxes'));
        } catch (\Exception $e) {
            Log::error('Listing Taxes error: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function storeTax
    public function storeTax(TaxRequest $request, $company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id);
            foreach ($request->taxes as $taxe) {
                $company->taxes()->updateOrCreate(
                    ['id' => $taxe['id']],
                    [
                        'created_by' => auth()->user()->id,
                        'tax_name' => $taxe['tax_name'],
                        'tax_amount' => $taxe['tax_amount'],
                        'amount_currency' => $taxe['amount_currency'],
                        'tax_threshold' => $taxe['tax_threshold'],
                        'threshold_currency' => $taxe['threshold_currency'],
                    ]
                );
            }
            // Redirect back with success message
            return redirect()->route('todo.step3', ['company_id' => encrypt_id($company_id)])->with('success', 'jobs added successfully.');
        } catch (\Exception $e) {
            Log::error('Welcome Tax error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    // Function todoStep3
    public function todoStep3($company_id)
    {
        try {
            $view = 'step-3';
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id);
            return view('admin.todo.index', compact('company', 'company_id', 'view'));
        } catch (\Exception $e) {
            Log::error('Welcome todo error: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function deductionTaxesDetails($company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id);
            $deductions = Deducation::where('company_id', $company_id)->get();
            $tax_Details = Tax::where('company_id', $company_id)->get();

            if (!$deductions || !$tax_Details) {
                abort(404, 'Deduction or Tax details not found for this company.');
            }

            return view('admin.todo.deduction_and_taxes', compact('deductions', 'tax_Details', 'company'));
        } catch (\Exception $e) {
            Log::error('Error fetching deduction and tax details: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function listingPaySchedule($company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $paySchedule = PaySchedule::where('company_id', $company_id)->first();
            return view('admin.questionnaire.step', compact('company_id', 'paySchedule'));
        } catch (\Exception $e) {
            Log::error('Listing Taxes error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function storePaySchedule(PayScheduleRequest $request, $company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id);
            $company->paySchedule()->updateOrCreate(
                ['id' => $request->id],
                [
                    'name' => 'Default',
                    'created_by' => auth()->user()->id,
                    'have_paid' => $request->have_paid,
                    'payroll_frequency' => $request->payroll_frequency,
                    'paycheck_date' => $request->paycheck_date,
                    'pay_start_date' => $request->pay_start_date,
                    'pay_end_date' => $request->pay_end_date,
                    'upcoming_payroll' => $request->upcoming_payroll,
                ]
            );
            return redirect()->route('todo.step4', ['company_id' => encrypt_id($company_id)])->with('success', 'jobs added successfully.');
        } catch (\Exception $e) {
            Log::error('PaySchdule error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function todoStep4($company_id)
    {
        try {
            $view = 'step-4';
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id);
            return view('admin.todo.index', compact('company', 'company_id', 'view'));
        } catch (\Exception $e) {
            Log::error('Welcome todo error: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Something went wrong. Please try again.');
        }
    }

    public function payScheduleDetails($company_id)
    {
        try {
            $company_id = decrypt_id($company_id);
            $company = Company::findOrFail($company_id);
            $paySchedule = PaySchedule::where('company_id', $company_id)->first();

            $periods = [];
            $initial = $paySchedule;
            // Check if data exists
            if (!$paySchedule) {
                abort(404, 'Deduction or Tax details not found for this company.');
            }

            $from = Carbon::parse($initial->pay_start_date);
            $to = Carbon::parse($initial->pay_end_date);
            $checkDate = Carbon::parse($initial->paycheck_date);

            // Determine days per frequency
            $days = match(strtolower($initial->payroll_frequency)) {
                'weekly' => 7,
                'bi-weekly' => 14,
                'semi-monthly' => 15,
                'monthly' => 30,
                'quarterly' => 90,
                'semi-annually' => 182,
                'annually' => 365,
                default => 7,
            };

            for ($i = 0; $i < 10; $i++) {
                $periods[] = [
                    'from' => $from->format('d-M-Y'),
                    'to' => $to->format('d-M-Y'),
                    'check_date' => $checkDate->format('d-M-Y'),
                    'status' => $i === 0 ? 'Current' : 'Upcoming',
                ];
        
                $from = $to->copy()->addDay();
                $to = $from->copy()->addDays($days - 1);
                $checkDate = $to->copy()->addDay();
            }

            return view('admin.pay_schedule.details', compact('paySchedule', 'company', 'periods'));
        } catch (\Exception $e) {
            Log::error('Error fetching deduction and tax details: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
}
