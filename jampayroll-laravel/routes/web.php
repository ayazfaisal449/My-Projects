<?php

use App\Enums\RoleEnum;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Employee\PaySlipController;
use App\Http\Controllers\Employee\SettingController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Employee\ToEvaluateController;
use App\Http\Controllers\Admin\Setting\StatusController;
use App\Http\Controllers\Employee\HrEvaluationController;
use App\Http\Controllers\Employee\LeaveRequestController;
use App\Http\Controllers\Admin\Setting\LocationController;
use App\Http\Controllers\Admin\Setting\LeaveTypeController;
use App\Http\Controllers\Employee\PeerEvaluationController;
use App\Http\Controllers\Employee\SelfEvaluationController;
use App\Http\Controllers\Admin\Setting\DepartmentController;
use App\Http\Controllers\Admin\Setting\PayRollConfiguration;
use App\Http\Controllers\Admin\Setting\PayScheduleController;
use App\Http\Controllers\Admin\Setting\SalaryStepConfiguration;
use App\Http\Controllers\Admin\Setting\AccuralPoliciesController;
use App\Http\Controllers\Admin\Setting\AccountConfigurationController;

######################
# Auth Routes        #
######################
Auth::routes();
Route::get('/', function () { return to_route('login'); });
Route::post('/register', [UserAuthController::class, 'register'])->name('register');
Route::post('/two_factor', [UserAuthController::class, 'twoFactor'])->name('two_factor');
Route::post('register/two_factor', [UserAuthController::class, 'twoFactorForRegister'])->name('register.two_factor');
Route::get('/two_factor', function () { return view('auth.two_factor'); })->name('two_factor_form');
Route::get('/resend_otp', [UserAuthController::class, 'resendOTP'])->name('resend_otp');

Route::middleware(['auth'])->group(function () {

    ########################
    # Employee Routes      #
    ########################
    Route::middleware(['auth','role:'.RoleEnum::EMPLOYEE->value])->prefix('employee')->name('employee.')->group(function () {
        Route::controller(HomeController::class)->group(function() {
            Route::get('/dashboard', 'employeeDashboard')->name('dashboard');
            Route::post('/clock-in', 'clockIn')->name('clock.in');
            Route::post('/clock-out', 'clockOut')->name('clock.out');
            Route::post('/attendance-note', 'attendanceNote')->name('attendance.note');
            Route::get('/attendance', 'attendance')->name('attendance');
        });
        // Route::get('/performance/self_evaluation',function(){
        //     return view('employee.performance.self_evaluation');
        // })->name('dashboard');
        // Route::get('/performance/peer_evaluation',function(){
        //     return view('employee.performance.peer_evaluation');
        // })->name('dashboard');

        Route::controller(PaySlipController::class)->group(function () {
            Route::get('/payslips', 'index')->name('payslips');
            Route::get('/payslips/{id}/view/{type}', 'show')->name('payslips.view');
        });

        Route::controller(LeaveRequestController::class)->prefix('leave_requests')->name('leave_requests.')->group(function () {
            Route::get('/', 'index')->name('lists');
            Route::post('/leave_requests/store', 'store')->name('store');
            Route::get('/check_leave_balance/{leaveId}', 'checkLeaveBalance')->name('check_leave_balance');
            Route::get('accrual_history', 'accrualHistory')->name('accrual_policy');
        });

        Route::prefix('performance')->name('performance.')->group(function() {
            Route::controller(SelfEvaluationController::class)->group(function () {
                Route::get('/self_evaluation', 'index')->name('self_evaluation');
                Route::get('/self_evaluation/process/{id}/{self_evaluation_id}', 'processSelfEvaluation')->name('process.self_evaluation');
                Route::get('/self_evaluation/view/{id}/{self_evaluation_id}', 'show')->name('self_evaluation.view');
                Route::post('/self_evaluation/store', 'store')->name('self_evaluation.store');
            });
            Route::controller(PeerEvaluationController::class)->group(function () {
                Route::get('/peer_evaluation', 'index')->name('peer_evaluation');
                Route::get('/create_peer', 'create')->name('create_peer');
                Route::get('/peer_evaluation/view/{id}/{for_evaluation_id}', 'show')->name('peer_evaluation.view');
            });
            Route::controller(HrEvaluationController::class)->group(function () {
                Route::get('/hr_evaluation', 'index')->name('hr_evaluation');
                Route::get('/hr_evaluation/view/{id}/{for_evaluation_id}', 'show')->name('hr_evaluation.view');
            });
            Route::controller(ToEvaluateController::class)->group(function () {
                Route::get('/requested_evaluations', 'index')->name('requested_evaluations');
                Route::get('/process_evaluation/{id}/{for_evaluation_id}', 'processEvaluation')->name('process_evaluation');
                Route::post('/store_evaluation', 'store')->name('store_evaluation');
                Route::get('/to_evaluation/view/{id}/{for_evaluation_id}', 'show')->name('to_evaluation.view');
            });
            
        });

        Route::controller(SettingController::class)->prefix('settings')->name('settings.')->group(function () {
            Route::get('/', 'index')->name('settings');
            Route::put('/', 'update')->name('update');
            Route::put('/bank_details', 'updateBankDetails')->name('bank_details');
        });
    
    });

    #################################
    # Onboarding Routes             #
    #################################

    # Welcome Company
    Route::get('welcome-company/{company_id}', [CompanyController::class, 'welcomeCompany'])->name('welcome_company');

    # Locations
    Route::prefix('location')->group(function () {
        Route::get('{company_id}', [CompanyController::class, 'listingLocation'])->name('location');
        Route::post('{company_id}', [CompanyController::class, 'storeLocation'])->name('location.store');
    });

    # Departments
    Route::prefix('department')->group(function () {
        Route::get('{company_id}', [CompanyController::class, 'listingDepartment'])->name('department');
        Route::post('{company_id}', [CompanyController::class, 'storeDepartment'])->name('department.store');
    });

    # Jobs
    Route::prefix('job')->group(function () {
        Route::get('{company_id}', [CompanyController::class, 'listingJob'])->name('job');
        Route::post('{company_id}', [CompanyController::class, 'storeJob'])->name('job.store');
    });

    # To-Do Steps
    Route::prefix('todo')->group(function () {
        Route::get('step1{company_id}', [CompanyController::class, 'todoStep1'])->name('todo');
        Route::get('step2/{company_id}', [CompanyController::class, 'todoStep2'])->name('todo.step2');
        Route::get('step3/{company_id}', [CompanyController::class, 'todoStep3'])->name('todo.step3');
        Route::get('step4/{company_id}', [CompanyController::class, 'todoStep4'])->name('todo.step4');
    });

    # Company Details
    Route::get('company/{company_id}', [CompanyController::class, 'companyDetails'])->name('company');

    # Pay Types
    Route::prefix('paytypes')->group(function () {
        Route::get('{company_id}', [CompanyController::class, 'listingPayTypes'])->name('paytypes');
        Route::post('{company_id}', [CompanyController::class, 'storePayType'])->name('paytypes.store');
    });

    # Shifts
    Route::prefix('shifts')->group(function () {
        Route::get('{company_id}', [CompanyController::class, 'listingShift'])->name('shifts');
        Route::post('{company_id}', [CompanyController::class, 'storeShift'])->name('shifts.store');
    });

    # Payroll Details
    Route::get('payroll-details/{company_id}', [CompanyController::class, 'payrollDetails'])->name('payroll_details');

    # Deductions
    Route::prefix('deduction')->group(function () {
        Route::get('{company_id}', [CompanyController::class, 'listingDeduction'])->name('deduction');
        Route::post('{company_id}', [CompanyController::class, 'storeDeduction'])->name('deduction.store');
    });

    # Taxes
    Route::prefix('taxes')->group(function () {
        Route::get('{company_id}', [CompanyController::class, 'listingTax'])->name('taxes');
        Route::post('{company_id}', [CompanyController::class, 'storeTax'])->name('taxes.store');
    });

    # Deduction Taxes
    Route::get('deduction-taxes/{company_id}', [CompanyController::class, 'deductionTaxesDetails'])->name('deduction_taxes');

    # Pay Schedule
    Route::prefix('payschedule')->group(function () {
        Route::get('{company_id}', [CompanyController::class, 'listingPaySchedule'])->name('payschedule');
        Route::post('{company_id}', [CompanyController::class, 'storePaySchedule'])->name('payschedule.store');
        Route::get('details/{company_id}', [CompanyController::class, 'payScheduleDetails'])->name('payschedule_details');
    });

    Route::prefix('employee')->group(function () {
        Route::get('{company_id}', [EmployeeController::class, 'employeeModel'])->name('employee');
        Route::get('employelist/{company_id}', [EmployeeController::class, 'employeeList'])->name('employelist_details');
        Route::post('employestore/{company_id}', [EmployeeController::class, 'storeEmployee'])->name('employee.store');
        Route::get('employeeSalary/{company_id}', [EmployeeController::class, 'employeeSalary'])->name('salaryhistory');
        Route::post('{company_id}', [EmployeeController::class, 'salaryStore'])->name('employeeSalary.store');
    });

    Route::get('/salary_history/add',function(){ return view('admin.todo.add_salary_history'); });
});


Route::get('/dummy', function () {
     \App\Models\EmployeeLeaveBalance::create([
            'employee_id' => 1,
            'leave_type_id' => 1,
            'year' => 2024,
            'yearly_total' => 24.0,
            'last_accrual_date' => '2024-12-31',
            'accrued' => 24.0,
            'used' => 8.5,  
            'reserved' => 2.0, 
            'rollover' => 0.0, 
            'lost' => 0.0,
            'adjusted' => 0.0,
            'borrowed_last_year' => 0.0,
            'pending_approval' => 0.0
        ]);
});

