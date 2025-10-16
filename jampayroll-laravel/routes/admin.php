<?php

use App\Http\Controllers\Admin\EmployeeManagement\EmployeeController as EmployeeManagementEmpController;
use App\Http\Controllers\Admin\EmployeeManagement\LeaveApplicationController;
use App\Http\Controllers\Admin\EmployeeManagement\PerformanceEvaluationController;
use App\Http\Controllers\Admin\EmployeeManagement\TimeTrackingController;
use App\Http\Controllers\Admin\PayrollManagement\DeductionController;
use App\Http\Controllers\Admin\PayrollManagement\PayrollProcessorController;
use App\Http\Controllers\Admin\PayrollManagement\ReportController;
use App\Http\Controllers\Admin\PayrollManagement\TaxController;
use App\Http\Controllers\Admin\RecruitmentOnboarding\ApplicantTrackingController;
use App\Http\Controllers\Admin\RecruitmentOnboarding\InboxController;
use App\Http\Controllers\Admin\RecruitmentOnboarding\JobPostingController;
use App\Http\Controllers\Admin\RecruitmentOnboarding\OnBoardingChecklistController;
use App\Http\Controllers\Admin\Setting\AccountConfigurationController;
use App\Http\Controllers\Admin\Setting\AccuralPoliciesController;
use App\Http\Controllers\Admin\Setting\CompanyJobController;
use App\Http\Controllers\Admin\Setting\DepartmentController;
use App\Http\Controllers\Admin\Setting\LeaveTypeController;
use App\Http\Controllers\Admin\Setting\LocationController;
use App\Http\Controllers\Admin\Setting\PayRollConfiguration;
use App\Http\Controllers\Admin\Setting\PayScheduleController;
use App\Http\Controllers\Admin\Setting\SalaryStepConfiguration;
use App\Http\Controllers\Admin\Setting\StatusController;
use App\Http\Controllers\Admin\Setting\UserAndRoleController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {

    #####################
    # Admin Routes      #
    #####################

    // Dashboard
    Route::middleware('chek-permission:dashboard_read,dashboard_full')->controller(HomeController::class)->group(function () {
        Route::get('/dashboard', 'companyDashboard')->name('dashboard');
        Route::get('/dashboard/pie-chart-data', 'getPieChartData')->name('dashboard.pieChartData');
    });

    Route::middleware(['chek-permission:settings_read,settings_full'])->prefix('settings')->group(function () {
        // Settings Company Details
        Route::controller(CompanyController::class)->group(function () {
            Route::get('details/', 'settingDetails')->name('details');
            Route::post('details/', 'updateDetails')->name('settingDetails.store');
        });

        // Settings Location
        Route::controller(LocationController::class)->name('setting.')->group(function () {
            Route::get('location', 'settingLocation')->name('location');
            Route::post('location', 'storeLocation')->name('location.store');
            Route::get('location/{id}/edit', 'editLocation')->name('location.edit');
            Route::put('location/{id}', 'updateLocation')->name('location.update');
            Route::delete('location/{id}', 'delete')->name('location.delete');
        });

        Route::controller(CompanyJobController::class)->name('setting.')->group(function () {
            Route::get('/jobs', 'index')->name('job.index');
            Route::post('/jobs', 'store')->name('job.store');
            Route::put('/jobs/{id}/update', 'update')->name('job.update');
            Route::delete('/jobs/{id}/delete', 'delete')->name('job.delete');
        });

        // Settings Department
        Route::controller(DepartmentController::class)->name('setting.')->group(function () {
            Route::get('department', 'departmentList')->name('department');
            Route::post('department', 'storeDepartment')->name('department.store');
            Route::get('department/{id}/edit', 'editDepartment')->name('department.edit');
            Route::put('department/{id}', 'updateDepartment')->name('department.update');
            Route::delete('department/{id}', 'delete')->name('department.delete');
        });

        Route::controller(PayRollConfiguration::class)->name('setting.')->group(function () {
            // Payroll Configuration
            Route::get('payroll_configuration', 'payrollConfiguration')->name('payroll.configuration');
            // Shift
            Route::post('shift', 'storeShift')->name('shift.store');
            Route::get('shift/{id}/edit', 'editShift')->name('shift.edit');
            Route::put('shift/{id}', 'updateShift')->name('shift.update');
            Route::delete('shift/{id}', 'deleteDelete')->name('shift.delete');
            // Paytype
            Route::post('paytype', 'storePaytype')->name('paytype.store');
            Route::delete('paytype/{id}', 'deletePaytype')->name('paytype.delete');
        });

        //Routes for Setting Status
        Route::controller(StatusController::class)->name('setting.')->group(function () {
            Route::post('/shift/status', 'shiftStatus')->name('shift.status');
            Route::post('/paytypes/status', 'paytypeStatus')->name('paytype.status');
            Route::post('/payroll/status', 'payrollStatus')->name('payroll.status');
            Route::post('/department/status', 'departmentStatus')->name('department.status');
            Route::post('/deduction/status', 'deductionStatus')->name('deduction.status');
            Route::post('/tax/status', 'taxStatus')->name('tax.status');
        });

        Route::controller(SalaryStepConfiguration::class)->group(function () {
            //Salary Step
            Route::get('salary_setup', 'salaryStepConfiguration')->name('settings.salary.step');
            //Deduction
            Route::post('deduction', 'storeDeduction')->name('setting.deduction.store');
            Route::get('deduction/{id}/edit', 'editDeduction')->name('setting.deduction.edit');
            Route::put('deduction/{id}', 'updateDeduction')->name('setting.deduction.update');
            Route::delete('deduction/{id}', 'deleteDeduction')->name('setting.deduction.delete');
            //Deduction
            Route::post('tax', 'storeTax')->name('setting.tax.store');
            Route::get('tax/{id}/edit', 'editTax')->name('setting.tax.edit');
            Route::put('tax/{id}', 'updateTax')->name('setting.tax.update');
            Route::delete('tax/{id}', 'deleteTax')->name('setting.tax.delete');
        });

        // PaySchedule
        Route::controller(PayScheduleController::class)->name('settings.')->group(function () {
            Route::get('payschedule', 'index')->name('payschedule.index');
            Route::get('payschedule/{id}/generate', 'payscheduleList')->name('payschedule');
            Route::put('payschedule/{id}', 'updatePaySchedule')->name('payschedule.update');
            Route::post('payschedule', 'storePaySchedule')->name('payschedule.store');
            Route::put('payschedule/update-notification/{id}', 'updatePayScheduleNotification')->name('payschedule.update.notification');
            Route::delete('/payschedule/{id}/delete', 'deletePayschedule')->name('payschedule.delete');
        });

        // Leave Types
        Route::controller(LeaveTypeController::class)->name('settings.')->group(function () {
            Route::get('leave_type', 'leaveTypelList')->name('leave_type');
            Route::post('leave_type', 'storeLeaveType')->name('leave_type.store');
            Route::get('leave_type/{id}/edit', 'editLeaveType')->name('leave_type.edit');
            Route::put('leave_type/{id}', 'updateLeaveType')->name('leave_type.update');
            Route::delete('leave_type/{id}', 'deleteLeaveType')->name('leave_type.delete');
        });

        // Accrual Policies
        Route::controller(AccuralPoliciesController::class)->name('settings.')->group(function () {
            Route::get('accrual_policies', 'accrualPolicieslList')->name('accrual_policies');
            Route::get('accrual_policies_add', 'accrualPoliciesAdd')->name('accrual_policies.add');
            Route::post('accrual_policies', 'storeAccrualPolicies')->name('accrual_policies.store');
            Route::post('accrual_policy/detail/{id}', 'storeAccrualPolicyDetail')->name('accrual_policy_detail.store'); // Ajax
            Route::get('accrual_policies/edit', 'editAccrualPolicies')->name('accrual_policies.edit');
            Route::post('accrual_policies/{id}', 'updateAccrualPolicies')->name('accrual_policies.update');
            Route::get('accrual_policies_view/{id}', 'accrualPoliciesView')->name('accrual_policies.view');
            Route::delete('accrual_policies/{id}', 'deleteAccrualPolicies')->name('accrual_policies.delete');
        });

        // Account Configuration
        Route::controller(AccountConfigurationController::class)->name('settings.')->group(function () {
            Route::get('account_configurtion', 'accountConfigurtionlList')->name('account_configurtion');
            Route::put('account_configurtion', 'updateAccountConfigurtion')->name('account_configurtion.update');
            Route::post('update', 'updatePassword')->name('update');
        });

        // User Roles
        Route::controller(UserAndRoleController::class)->name('settings.')->group(function () {
            Route::get('/user-roles', 'index')->name('users.roles');
            Route::get('/user-roles/create', 'create')->name('user.roles.create');
            Route::post('/user-roles', 'store')->name('user.roles.store');
            Route::get('/user-roles/{id}/edit', 'edit')->name('user.roles.edit');
            Route::put('/user-roles/{id}', 'update')->name('user.roles.update');
            Route::delete('/user-roles/{id}', 'destroy')->name('user.roles.destroy');

            Route::post('/user/send-invite', 'sendInvite')->name('user.invite.send');
            Route::put('/user/edit-invite/{id}', 'updateInvite')->name('user.invite.update');
            Route::delete('/user/delete-invite/{id}', 'deleteInvite')->name('user.invite.delete');
            Route::put('/user/update-status', 'updateStatus')->name('user.status.update');
        });
    });

    Route::middleware(['chek-permission:employee_read,employee_full'])->prefix('employee-management')->group(function () {
        Route::prefix('employee')->name('emp.')->controller(EmployeeManagementEmpController::class)->group(function () {
            Route::get('/', 'index')->name('lists');
            Route::get('/create', 'create')->name('create');
            Route::post('/store-employee', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('delete');
            Route::get('/{id}/show', 'show')->name('show');
            Route::get('/download/{path}', 'download')->where('path', '.*')->name('download');
            Route::post('/send-portal-invite', 'sendPortalInvite')->name('send.portal.invite');

            Route::post('/{id}/update-bank-details', 'updateBankDetails')->name('update.bank.details');
            Route::post('/{id}/remove-attachment', 'removeAttachment')->name('remove.attachment');
            Route::get('/employee/auto-calculate-hours', 'autoCalculateHours')->name('auto-calculate-hours');
            Route::post('/attach-deduction/{emp_id}', 'attachDeduction')->name('emp.attach-deduction');
            Route::put('/edit-attach-deduction/{id}', 'editAttachDeduction')->name('emp.edit-attach-deduction');
            Route::delete('/delete-attach-deduction/{id}', 'deleteDeduction')->name('emp.delete-attach-deduction');
            Route::post('/deduction/status-update', 'deductionStatusUpdate')->name('emp.deduction.status');
            Route::get('/export-template', 'exportTemplate')->name('export.template');
            Route::post('/import', 'import')->name('import');
            Route::get('/import-status', 'importStatus')->name('import.status');
        });
        Route::prefix('time-trackings')->name('emp.time-tracking.')->controller(TimeTrackingController::class)->group(function () {
            Route::get('/', 'index')->name('lists');
            Route::put('/{id}/update-attendance', 'attendanceUpdate')->name('update.attendance');
            Route::get('/attendance', 'attendance')->name('attendance');
        });
        Route::prefix('leave-applications')->name('emp.leave-applications.')->controller(LeaveApplicationController::class)->group(function () {
            Route::get('/', 'index')->name('lists');
            Route::put('/{id}/update-status', 'updateStatus')->name('update.status');
            Route::get('/download-pdf', 'downloadLeaveRequestPdf')->name('download.pdf');
        });
        Route::prefix('performance-evaluations')->name('emp.performance-evaluations.')->group(function () {
            Route::controller(PerformanceEvaluationController::class)->group(function () {
                Route::get('/{view?}', 'index')->name('lists');
                Route::post('/store-scale', 'storeScale')->name('store.scale');
                Route::post('/store-evaluation', 'storeEvaluation')->name('store.evaluation');
                Route::post('/get-scale-list', 'getScaleList')->name('get.scale.list'); // Ajax Request
                Route::delete('delete-template/{id}', 'deleteTemplate')->name('delete.template');
                Route::delete('delete-assign-template/{id}', 'deleteAssignTemplate')->name('delete.assign_template');
                Route::put('update-template/{id}', 'updateTemplate')->name('update.template');
                Route::post('/get-evaluation-template/{type}', 'getTemplate')->name('get.evaluation.template');
                Route::post('/get-assigned-employee-list', 'getAssignedEmployeeList')->name('get.assigned.employee.list');
                Route::post('/assign-template', 'assignTemplate')->name('assign.template');
                Route::post('/update-due-date/{id}', 'updateDueDate')->name('update.due.date');
                Route::post('calculate-score', 'calculateScore')->name('calculate.score');
            });
        });
    });

    Route::middleware(['chek-permission:payroll_read,payroll_full'])->prefix('payroll-management')->group(function () {
        Route::prefix('payroll-processor')->name('payroll-processor.')->controller(PayrollProcessorController::class)->group(function () {
            Route::get('/schedules-lists', 'index')->name('schedule-list.index');
            Route::get('/schedules/{id}', 'generatePayroll')->name('schedule-list');
            Route::get('/off-cycle', 'offCycle')->name('off-cycle');
            Route::post('/off-cycle/generate', 'generateOffCycle')->name('off-cycle.generate');
            Route::get('/close-process', 'closeProcess')->name('close-process');
            Route::get('/closed', 'payrollClosed')->name('closed');
            Route::get('process', 'payrollProcess')->name('process');
            Route::get('/payroll/employee', 'payrollEmployee')->name('payroll.employee');
            Route::post('/payroll-process/store', 'storePayroll')->name('payroll.save');
            Route::post('/payroll/recalculate', 'recalculate')->name('payroll.recalculate');
            Route::post('/payroll/close', 'closePayroll')->name('close.payroll');
            Route::delete('/apply_adjustments/{id}/delete', 'applyAdjustments')->name('adjustment.delete');
        });
        Route::prefix('deductions')->name('deductions.')->controller(DeductionController::class)->group(function () {
            Route::get('/', 'index')->name('lists');
        });
        Route::prefix('taxes')->name('taxes.')->controller(TaxController::class)->group(function () {
            Route::get('/', 'index')->name('lists');
        });
        Route::prefix('reports')->name('reports.')->controller(ReportController::class)->group(function () {
            Route::get('/', 'index')->name('lists');
            Route::get('/bank_report', function () {
                return view('admin.payrolls.reports.bank_report');
            });
        });
    });

    Route::prefix('recruitment-onboarding')->name('recruitment-onboarding.')->group(function () {
        Route::controller(JobPostingController::class)->prefix('job-posting')->name('job-posting.')->group(function () {
            Route::get('/', 'index')->name('lists');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/show', 'show')->name('show');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/{id}', 'update')->name('update');
            Route::post('update-status', 'updateStatus')->name('update-status');
        });
        Route::controller(ApplicantTrackingController::class)->prefix('applicant-tracking')->name('applicant-tracking.')->group(function () {
            Route::get('/', 'index')->name('lists');
            Route::post('applicant/{id}/store', 'store')->name('store');
            Route::get('/download/{path}', 'download')->where('path', '.*')->name('download');
            Route::put('update-status', 'updateStatus')->name('update-status');
            Route::put('/{id}/update', 'update')->name('update');
        });
        Route::controller(OnBoardingChecklistController::class)->prefix('on-boarding-checklist')->name('on-boarding-checklist.')->group(function () {
            Route::get('/', 'checklists')->name('checklist.lists');
            Route::get('/checklists/completed', 'completedTasks')->name('checklist.completed');
            Route::get('checklist/templates', 'checklistTemplates')->name('checklist_template.lists');
            Route::get('/create', 'createChecklist')->name('checklist.create');
            Route::post('/store/checklist', 'storeChecklist')->name('checklist.store');
            Route::get('/edit/checklist/{id}', 'editChecklist')->name('checklist.edit');
            Route::put('/update/checklist/{id}', 'updateChecklist')->name('checklist.update');
            Route::get('/create/checklist_temp', 'createTemplate')->name('checklist_template.create');
            Route::post('/store/checklist-template', 'storeChecklistTemplate')->name('checklist_template.store');
            Route::get('/view/checklist-temp/{id}', 'viewTemplate')->name('checklist_template.view');
            Route::get('/edit/checklist-temp/{id}', 'editTemplate')->name('checklist_template.edit');
            Route::put('/update/checklist-template/{id}', 'updateTemplate')->name('checklist_template.update');
            Route::delete('/delete/checklist-template/{id}', 'deleteTemplate')->name('checklist_template.delete');
            Route::post('checklist/update-status/{id}', 'updateStatus')->name('checklist.update-status');
            Route::post('checklist-template/bulk-status/{id}/{status_type}', 'bulkStatus')->name('checklist_template.bulk-status');
            Route::post('checklist-template/load-template', 'loadHtml')->name('checklist_template.load-template');
            Route::post('checklist-template/update-single-checklist-temp/status/{id}', 'updateSingleChecklistTempStatus')->name('checklist_template.single-checklist-temp-status');
        });
        Route::controller(InboxController::class)->prefix('inbox')->name('inbox.')->group(function () {
            Route::get('/', 'index')->name('lists');
            Route::post('/chat/add-user', 'addChatUser')->name('chat.add-user');
            Route::post('send/mail', 'sendMail')->name('mail.send');
            Route::get('/message/attachment/download/{id}', 'download')->name('download');
        });
    });

    Route::get('/addemployee', function () {
        return view('admin.employee.addmodal');
    });
    Route::get('/addemployeescv', function () {
        return view('admin.employee.addmodalcsv');

    });
    Route::get('/employee/create', function () {
        return view('admin.employee.create');

    });
    // Route::get('/employee/profile/{view?}',function($view='index'){
    //     return view('admin.employee.profile',compact('view'));
    // });
    // Route::get('employee/profile/pay_slips/view',function(){
    //     return view('admin.employee.managment_tabs.pay_slip_view');
    // })->name('payslip.view');
    Route::get('/employee/time_tracking', function () {
        return view('admin.employee.time_tracking');
    });

    // +++++++++++++++++++++++++

    //    Route::get('/payschedule',function(){
    //     return view('admin.pay_schedule.details');
    // });

    // Route::get('/add_shift',function(){
    //     return view('admin.questionnaire.shifts');
    // });

    // Route::get('/add_paytypes',function(){
    //     return view('admin.questionnaire.paytypes');
    // });

    // Route::get('/todo/{?}',function($view="step-1"){
    //     return view('admin.todo.index',compact('view'));
    // });

    // Route::get('/company',function(){
    //     return view('admin.company.details');

    // });

    // Route::get('/welcome',function(){
    //     return view('admin.welcome')->name('welcome');
    // });

    // Route::get('/email',function(){
    //     return view('auth.passwords.email');
    // });
    // Route::get('/password',function(){
    //     return view('auth.passwords.reset');
    // });
    // Route::get('/step',function(){
    //     return view('admin.questionnaire.step');
    // });
    // Route::get('/add_location',function(){
    //     return view('admin.questionnaire.location');
    // });
    // Route::get('/add_department',function(){
    //     return view('admin.questionnaire.department');
    // });
    Route::get('/add_jobtitle', function () {
        return view('admin.questionnaire.jobs');
    });
    // Route::get('/welcome',function(){
    //     return view('admin.welcome');
    // });

    // Route::get('/todo/{view?}',function($view="step-1"){
    //     return view('admin.todo.index',compact('view'));
    // });
    // Route::get('/add_deduction',function(){
    //     return view('admin.todo.deduction');
    // });
    Route::get('/add_paytypes', function () {
        return view('admin.questionnaire.paytypes');
    });
    Route::get('/add_shift', function () {
        return view('admin.questionnaire.shifts');
    });
    Route::get('/add_taxes', function () {
        return view('admin.todo.taxes');
    });
    Route::get('/company', function () {
        return view('admin.company.details');

    });
    Route::get('/payroll', function () {
        return view('admin.payrolls.details');

    });
    Route::get('/payschedule', function () {
        return view('admin.pay_schedule.details');
    });
    Route::get('/deduction_and_taxes', function () {
        return view('admin.todo.deduction_and_taxes');

    });

    Route::get('/addemployee', function () {
        return view('admin.employee.addmodal');
    });
    Route::get('/addemployeescv', function () {
        return view('admin.employee.addmodalcsv');

    });
    Route::get('/employee/create', function () {
        return view('admin.employee.create');

    });
    // Route::get('employee/profile/pay_slips/view',function(){
    //     return view('admin.employee.managment_tabs.pay_slip_view');
    // })->name('payslip.view');

    Route::get('/salary_history/add', function () {
        return view('admin.todo.add_salary_history');
    });
    // Route::get('/hiring/dashboard',function(){
    //     return view('admin.hiring.dashboard');
    // });
    // Route::get('/hiring/communications',function(){
    //     return view('admin.hiring.communications.index');
    // });
    // Route::get('/hiring/create_job',function(){
    //     return view('admin.hiring.pages.create_job');
    // });
    // Route::get('/hiring/view_job',function(){
    //     return view('admin.hiring.pages.job_view');
    // });
    // Route::get('/hiring/applications',function(){
    //     return view('admin.hiring.pages.applications');
    // });
    // Route::get('/hiring/onboarding',function(){
    //     return view('admin.hiring.pages.onboarding');
    // });
    Route::get('/payroll/payroll_summary', function () {
        return view('admin.payrolls.reports.summary');
    });
    Route::get('/payroll/breakdown_report', function () {
        return view('admin.payrolls.reports.breakdown_report');
    });
    Route::get('/payroll/payroll_cost', function () {
        return view('admin.payrolls.reports.payrollcost');
    });
    Route::get('/payroll/salary_statment', function () {
        return view('admin.payrolls.reports.salary_statment');
    });
    Route::get('/payroll/departmental_report', function () {
        return view('admin.payrolls.reports.departmental_report');
    });
    Route::get('/payroll/employee_details', function () {
        return view('admin.payrolls.reports.employee_details');
    });
    Route::get('/payroll/tax_s01', function () {
        return view('admin.payrolls.reports.tax_s01');
    });
    Route::get('/payroll/employee_details', function () {
        return view('admin.payrolls.reports.employee_details');
    });
    Route::get('/payroll/cash_report', function () {
        return view('admin.payrolls.reports.cash_report');
    });
    Route::get('/payroll/salary_statment/view', function () {
        return view('admin.payrolls.reports.statment_view');
    });
    Route::get('/payroll/details', function () {
        return view('admin.payrolls.details');
    });
    // Route::get('/settings',function(){
    //     return view('admin.settings.index');
    // });

    // Route::get('/settings/{view?}', function ($view = 'location') {
    //     return view('admin.settings.' . $view);
    // })->name('settings.location');

    // Route::get('/settings/{view?}',function($view='index'){
    //     return view(view: 'settings.'. $view);
    // })->name('settings.view');

    Route::get('/settings/accural/view', function () {
        return view(view: 'settings.accural_view');
    });
    Route::get('/settings/accural/new', function () {
        return view(view: 'settings.accural_new');
    });
    Route::get('/settings/accural/edit', function () {
        return view(view: 'settings.accural_edit');
    });
});
