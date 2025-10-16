<?php

use App\Http\Controllers\admin\AuthController;
use App\Http\Controllers\admin\CaseController;
use App\Http\Controllers\admin\CaseManagerController;
use App\Http\Controllers\admin\ClientController;
use App\Http\Controllers\admin\SettingController;
use App\Http\Controllers\admin\SubContractorController;
use App\Http\Controllers\advisor\AdvisorCasesController;
use App\Http\Controllers\advisor\AdvisorSettingController;
use App\Http\Controllers\attorney\AttorneyCasesController;
use App\Http\Controllers\attorney\AttorneySettingController;
use App\Http\Controllers\casemanager\ManagerCaseController;
use App\Http\Controllers\casemanager\ManagerClientController;
use App\Http\Controllers\casemanager\ManagerSettingController;
use App\Http\Controllers\client\CasesController;
use App\Http\Controllers\client\ClientSettingController;
use App\Http\Controllers\client\OnboardingProcessController;
use App\Http\Controllers\client\PaymentController;
use App\Http\Controllers\client\PaypalController;
use App\Http\Controllers\client\StripeInstallmentController;
use App\Http\Controllers\common\CalendlyController;
use App\Http\Controllers\common\DatalistController;
use App\Http\Controllers\common\DocumentController;
use App\Http\Controllers\common\DocusignController;
use App\Http\Controllers\common\GavelController;
use App\Http\Controllers\common\PdfController;
use App\Http\Controllers\common\TaskController;
use App\Http\Controllers\common\WordExportController;
use App\Http\Controllers\frontend\HomeController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Symfony\Component\Console\Output\BufferedOutput;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('run-migrations', function () {
    if (! defined('STDIN')) {
        define('STDIN', fopen('php://stdin', 'r'));
    }
    $outputBuffer = new BufferedOutput();
    // Running the migration with the --force flag
    Artisan::call('migrate:fresh --seed --force', [], $outputBuffer);
    // Clearing the cache
    Artisan::call('optimize:clear', [], $outputBuffer);
    return nl2br($outputBuffer->fetch());
});
Route::get('run-migrations-only', function () {
    if (! defined('STDIN')) {
        define('STDIN', fopen('php://stdin', 'r'));
    }
    $outputBuffer = new BufferedOutput();
    // Running the migration with the --force flag
    Artisan::call('migrate --force', [], $outputBuffer);
    // Clearing the cache
    Artisan::call('optimize:clear', [], $outputBuffer);
    return nl2br($outputBuffer->fetch());
});
//frontend web routes
Route::get('/', [HomeController::class, 'index'])->name('frontend.index');
Route::get('/about', [HomeController::class, 'about'])->name('frontend.about');
Route::get('/plans', [HomeController::class, 'plan'])->name('frontend.plans');
Route::get('/take-quiz', [HomeController::class, 'quiz'])->name('frontend.take.quiz');
Route::get('/how-it-work', [HomeController::class, 'howWork'])->name('frontend.how.work');
Route::get('/resources', [HomeController::class, 'resources'])->name('frontend.resources');
Route::get('/resources/detail', [HomeController::class, 'resourceDetail'])->name('frontend.resource.detail');
Route::get('/otp/verify/{id}', [AuthController::class, 'otpVerify'])->name('user.account.verify');
Route::get('/resend/itp/{id}', [AuthController::class, 'resendOTP'])->name('user.resend.otp')->middleware('throttle:3,1');
Route::post('/resend/itp', [AuthController::class, 'otpConfirm'])->name('user.opt.confirm');
Route::get('/get-ip', [AuthController::class, 'get_client_ip'])->name('user.client.ip');
Route::get('/auto-login', [AuthController::class, 'AutoLoginHandle'])->name('autologin.redirect')->middleware('throttle:3,1');
// Route::get('/', function () {
//     // return view('auth.login');

// })->name('main.login');
Route::get('/user/register/{id}', [AuthController::class, 'register'])->name('user.account.register')->middleware('throttle:3,1');
//forgot password routes
Route::get('forgot-Password', [AuthController::class, 'forgot_password'])->name('forgot.password')->middleware('throttle:3,1');
Route::post('forgot-password/submit', [AuthController::class, 'forgotPasswordSubmit'])->name('forgot.password.submit');
Route::get('/reset-form/{id}', [AuthController::class, 'resetForm'])->name('reset.password.form');
Route::post('/reset-form/submit', [AuthController::class, 'resetFormSubmit'])->name('reset.password.submit');

Route::middleware('auth')->group(function () {
    //common switch to domain and sub domain routes
    Route::get('/switch/manual-gavel/cases', [AuthController::class, 'switchManualGavelCase'])->name('switch.manual.gavel.cases');
    Route::post('client-case-type/update', [ClientController::class, 'clientCaseTypeUpdate'])->name('admin.client.update.case.type');
    //****** admin routes **************
    Route::group(['middleware' => ['role:Admin'], 'prefix' => 'admin'], function () {

        Route::get('/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');

        Route::get('/delete/all-pending/checkouts', [AuthController::class, 'deleteAllPending'])->name('admin.delete.all.pending_checkout_users');
        Route::resource('client', ClientController::class);
        Route::post('client-store-manually', [ClientController::class, 'RegisterManually'])->name('admin.client.store_manually');
        Route::post('client-update', [ClientController::class, 'update'])->name('admin.client.update');
        Route::get('client/status-update/{id}', [ClientController::class, 'statusUpdate'])->name('update.client.status');
        Route::get('client/case-details/{id}', [ClientController::class, 'CleintCasedetails'])->name('admin.client.casedetail');
        Route::post('/client/case-note/store', [ClientController::class, 'caseNoteStore'])->name('admin.case.note.store');
        Route::get('resend-invite/{id}', [ClientController::class, 'resendInvite'])->name('admin.client.resend.invite');
        Route::delete('delete-invite/{id}', [ClientController::class, 'deleteInvite'])->name('admin.client.delete.invite');
        Route::get('client/ajax-filter/{status}', [ClientController::class, 'AjaxFilter'])->name('client.ajax.filter');
        Route::get('client-login/{id}', [ClientController::class, 'loginAsClient'])->name('admin.client.client-login');

        Route::resource('case-manager', CaseManagerController::class);
        Route::resource('casemanager', CaseManagerController::class);
        Route::get('casemanager/status-update/{id}', [CaseManagerController::class, 'statusUpdate'])->name('update.casemanager.status');
        Route::get('case/manager/client-details', [CaseManagerController::class, 'CleintDetails'])->name('casemanager.client.details');
        Route::get('casemanager/case-details/{id}', [ClientController::class, 'CleintCasedetails'])->name('admin.casemanager.casedetail');
        Route::post('casemanager-update', [CaseManagerController::class, 'update'])->name('admin.manager.update');
        Route::get('casemanager-invite/{id}', [CaseManagerController::class, 'resendInvite'])->name('casemanager.resend.invite');
        Route::delete('casemanager-delete-invite/{id}', [CaseManagerController::class, 'deleteInvite'])->name('casemanager.delete.invite');
        Route::get('casemanager/ajax-filter/{status}', [CaseManagerController::class, 'AjaxFilter'])->name('casemanagers.ajax.filter');

        Route::resource('advisors', SubContractorController::class);
        Route::get('advisors/status-update/{id}', [SubContractorController::class, 'statusUpdate'])->name('update.advisor.status');
        Route::post('advisors-update', [SubContractorController::class, 'update'])->name('admin.advisor.update');
        Route::get('advisors-invite/{id}', [SubContractorController::class, 'resendInvite'])->name('advisor.resend.invite');
        Route::delete('advisors-delete-invite/{id}', [SubContractorController::class, 'deleteInvite'])->name('advisor.delete.invite');
        Route::get('advisors/ajax-filter/{status}', [SubContractorController::class, 'AjaxFilter'])->name('advisors.ajax.filter');

        Route::get('sub-contractor/case-details/{id}', [ClientController::class, 'CleintCasedetails'])->name('admin.subcontractor.casedetail');
        Route::resource('cases', CaseController::class);

        Route::get('kanban-details/{id}/{stage}', [CaseController::class, 'kanbancase'])->name('admin.ckanban.case');

        Route::resource('setting', SettingController::class);
        Route::post('setting/coupon_submit', [SettingController::class, 'CouponSubmit'])->name('admin.CouponSubmit');
        Route::post('setting/coupon_update', [SettingController::class, 'CouponUpdate'])->name('admin.CouponUpdate');
        Route::get('setting/status_update/{id}/{status}', [SettingController::class, 'CouponStatusUpdate'])->name('admin.CouponStatusUpdate');
        Route::get('setting/delete_coupon/{id}', [SettingController::class, 'CouponDelete'])->name('admin.CouponDelete');
        Route::get('/template-edit/{id}', [SettingController::class, 'templateEdit'])->name('admin.template.edit');
        Route::post('/template-update', [SettingController::class, 'templateUpdate'])->name('admin.template.update');
        Route::post('/case-type', [SettingController::class, 'caseTypeStore'])->name('admin.casetype.store');
        Route::post('/case-type-edit', [SettingController::class, 'caseTypeEdit'])->name('admin.casetype.edit');
        Route::post('/package/plan-update', [SettingController::class, 'planUpdate'])->name('admin.plan.update');

        Route::post('/profile-update', [SettingController::class, 'update'])->name('admin.profile.update');
        Route::post('/password-update', [SettingController::class, 'updatePassword'])->name('admin.password.update');

        Route::post('/profile-image/update', [SettingController::class, 'updateImage'])->name('admin.image.update');
        Route::post('/website-setting', [SettingController::class, 'websiteSetting'])->name('admin.website.setting');

        Route::post('/task-store', [TaskController::class, 'store'])->name('admin.task.store');
        Route::get('/task-edit/{id}', [TaskController::class, 'edit'])->name('admin.task.edit');
        Route::post('/task-comment-store', [TaskController::class, 'commentstore'])->name('admin.task.comment.store');
        Route::post('/task-comment-show/{id}', [TaskController::class, 'show'])->name('admin.task.comment.show');

        Route::get('/template-view/{id}/{case_id}', [TaskController::class, 'clientTemplate'])->name('admin.template.show');

        Route::get('/tooltips', [TaskController::class, 'tooltips'])->name('admin.tooltips');
        Route::post('/tooltip-store', [TaskController::class, 'tooltipStore'])->name('admin.tooltip.store');
        Route::get('/tooltip-edit/{id}', [TaskController::class, 'tooltipEdit'])->name('admin.tooltip.edit');
        Route::post('/tooltip-update', [TaskController::class, 'tooltipUpdate'])->name('admin.tooltip.update');
        Route::delete('/promotional/delete/{id}', [OnboardingProcessController::class, 'promotionalDelete'])->name('admin.promotional.email.delete');
        Route::delete('/subscriber/delete/{id}', [HomeController::class, 'subscribeDelete'])->name('admin.subscriber.email.delete');

    });

    //****** Case Manager routes **************

    Route::group(['middleware' => ['role:Case Manager'], 'prefix' => 'casemanager'], function () {

        Route::get('/dashboard', [AuthController::class, 'CaseManagerDashboard'])->name('case.manager.dashboard');

        Route::resource('clients', ManagerClientController::class);
        Route::post('client-store', [ClientController::class, 'store'])->name('casemanager.client.store');
        Route::get('client/ajax-filter/{status}', [ManagerClientController::class, 'AjaxFilter'])->name('casemanager.client.ajax.filter');
        Route::post('client-update', [ManagerClientController::class, 'update'])->name('casemanager.client.update');
        Route::get('client/status-update/{id}', [ClientController::class, 'statusUpdate'])->name('manager.update.client.status');

        Route::post('/client/case-note/store', [ClientController::class, 'caseNoteStore'])->name('manager.case.note.store');

        Route::get('client/case-details/{id}', [ManagerClientController::class, 'CleintCasedetails'])->name('casemanager.client.casedetail');
        Route::get('resend-invite/{id}', [ClientController::class, 'resendInvite'])->name('client.resend.invite');

        Route::resource('mcases', ManagerCaseController::class);
        Route::get('kanban-details/{id}/{stage}', [ManagerCaseController::class, 'kanbancase'])->name('casemanager.ckanban.case');
        Route::get('mcase-complete/{id}', [ManagerCaseController::class, 'caseComplete'])->name('casemanager.case.complete');

        Route::resource('msetting', ManagerSettingController::class);
        Route::post('/profile-image/update', [ManagerSettingController::class, 'updateImage'])->name('casemanager.image.update');
        Route::post('/password-update', [ManagerSettingController::class, 'updatePassword'])->name('casemanager.password.update');

        Route::post('/task-store', [TaskController::class, 'store'])->name('case-manager.task.store');
        Route::get('/task-edit/{id}', [TaskController::class, 'edit'])->name('case-manager.task.edit');
        Route::post('/task-comment-store', [TaskController::class, 'commentstore'])->name('case-manager.task.comment.store');
        Route::post('/task-comment-show/{id}', [TaskController::class, 'show'])->name('case-manager.task.comment.show');

        Route::get('/template-view/{id}/{case_id}', [TaskController::class, 'clientTemplate'])->name('casemanager.template.show');
    });

    //****** Case Advisor routes **************
    Route::get('/advisor/registor/{id}', [AuthController::class, 'AttorneyDashboard'])->name('advisors.account.register');

    Route::group(['middleware' => ['role:Advisor'], 'prefix' => 'advisor'], function () {

        Route::get('/dashboard', [AuthController::class, 'AdvisorDashboard'])->name('advisor.dashboard');

        Route::resource('adsetting', AdvisorSettingController::class);
        Route::post('/password-update', [AdvisorSettingController::class, 'updatePassword'])->name('advisor.password.update');

        Route::resource('adcases', AdvisorCasesController::class);
        Route::get('case-details/{id}/{stage}', [AdvisorCasesController::class, 'kanbancase'])->name('advisor.ckanban.case');

        Route::post('/task-store', [TaskController::class, 'store'])->name('advisor.task.store');
        Route::get('/task-edit/{id}', [TaskController::class, 'attorneyTask'])->name('advisor.task.edit');
        Route::post('/task-comment-store', [TaskController::class, 'commentstore'])->name('advisor.task.comment.store');
        Route::get('/template-view/{id}/{case_id}', [TaskController::class, 'clientTemplate'])->name('advisor.template.show');
    });
    //****** Case Attorney routes **************
    Route::group(['middleware' => ['role:Attorney'], 'prefix' => 'attorney'], function () {

        Route::get('/dashboard', [AuthController::class, 'AttorneyDashboard'])->name('attorney.dashboard');

        Route::resource('atsetting', AttorneySettingController::class);
        Route::post('/profile-image/update', [AttorneySettingController::class, 'updateImage'])->name('attorney.image.update');
        Route::post('/password-update', [AttorneySettingController::class, 'updatePassword'])->name('attorney.password.update');
        Route::resource('atcases', AttorneyCasesController::class);

        Route::get('kanban-details/{id}/{stage}', [AttorneyCasesController::class, 'kanbancase'])->name('attorney.ckanban.case');
        Route::post('/task-store', [TaskController::class, 'store'])->name('attorney.task.store');
        Route::get('/task-edit/{id}', [TaskController::class, 'attorneyTask'])->name('attorney.task.edit');
        Route::post('/task-comment-store', [TaskController::class, 'commentstore'])->name('attorney.task.comment.store');

        Route::get('/template-generate/{id}/', [AttorneyCasesController::class, 'TemplateGenerate'])->name('attroney.template.generate');
        Route::get('/template-re-generate/{id}/{case_id}', [AttorneyCasesController::class, 'TemplateRegenerate'])->name('attorney.template.regenerate');

        Route::get('/template-view/{id}/{case_id}', [TaskController::class, 'clientTemplate'])->name('attorney.template.show');
        Route::get('/template-accept/{id}', [TaskController::class, 'attorneyTemplateAccept'])->name('attorney.template.accept');
        Route::get('/template-reject/{id}', [TaskController::class, 'attorneyTemplateReject'])->name('attorney.template.reject');
        Route::get('/template-bypass/{id}', [TaskController::class, 'attorneyTemplateByPass'])->name('attorney.template.bypass');
        Route::get('/pdf-reject/{id}', [TaskController::class, 'attorneyPdfReject'])->name('attorney.pdf.reject');
        // Route::get('/template-send-forapproval/{id}/{status}', [TaskController::class, 'sendForApproval'])->name('attorney.template.send.approval');
        Route::get('/template-mark-complete/{id}', [TaskController::class, 'markComplete'])->name('attorney.template.mark.complete');

        Route::get('/pdf-generate/{id}/{case_id}/{povit_id}', [PdfController::class, 'print'])->name('attorney.pdf.generate');

    });

    //****** client routes **************

    Route::get('/client/registration/{id}', [AuthController::class, 'AttorneyDashboard'])->name('client.account.register');

    Route::group(['middleware' => ['role:Client'], 'prefix' => 'client'], function () {

        Route::get('/dashboard', [AuthController::class, 'clientDashboard'])->name('client.dashboard');
        Route::resource('ccases', CasesController::class);

        Route::get('/cases-show/{id}/{stage}', [CasesController::class, 'show'])->name('client.cases.show');
        Route::get('/my-vault', [CasesController::class, 'myVault'])->name('client.vault.index');

        Route::post('/task-store', [TaskController::class, 'store'])->name('client.task.store');
        Route::get('/task-edit/{id}', [TaskController::class, 'edit'])->name('client.task.edit');
        Route::post('/task-comment-store', [TaskController::class, 'commentstore'])->name('client.task.comment.store');

        Route::get('/template-view/{id}/{case_id}', [TaskController::class, 'clientTemplate'])->name('client.template.show');
        // Route::get('/template-view/{id}', [CasesController::class, 'clientTemplate'])->name('client.template.show');

        Route::get('/client/editonboarding', [OnboardingProcessController::class, 'clientInfo'])->name('editonbordingprocess');

        Route::resource('csetting', ClientSettingController::class);
        Route::get('/cancel_everGuard_sub/{id}', [ClientSettingController::class, 'CancelEverGuardSub'])->name('CancelEverGuardSub');
        Route::post('/profile-image/update', [ClientSettingController::class, 'updateImage'])->name('client.image.update');
        Route::post('/password-update', [ClientSettingController::class, 'updatePassword'])->name('client.password.update');

        // Route::get('/template-approve/{id}/{status}', [TaskController::class, 'clientTemplateApprove'])->name('client.template.approve');
        Route::post('/template-approve-reject', [GavelController::class, 'clientTemplateApprove'])->name('client.template.action');
        // Route::post('/template-reject', [TaskController::class, 'clientTemplateReject'])->name('client.template.reject');
    });

    //common routs
    Route::get('/task-makr-complete/{id}', [TaskController::class, 'makrComplete'])->name('case.task.complete');
    Route::get('/my-task', [TaskController::class, 'myTask'])->name('my.task');
    Route::post('/update-task', [TaskController::class, 'update'])->name('common.task.update');
    Route::delete('/delete-task/{id}', [TaskController::class, 'destroy'])->name('common.task.delete');

    Route::get('/case-stage-update', [TaskController::class, 'stageUpdate'])->name('update.case.stage');
    Route::resource('client-document', DocumentController::class);
    Route::post('/replace-document', [DocumentController::class, 'replaceDocument'])->name('replace.document.store');
    Route::post('/case-stage-update', [TaskController::class, 'caseStageUpdate'])->name('case.stage.update');

    Route::get('/edit-template/{id}/{case_id}', [TaskController::class, 'editTemplate'])->name('common.template.edit');
    Route::post('/update-template/{id}', [TaskController::class, 'updateTemplate'])->name('common.template.update');

    Route::get('/selected-templates/{id}', [TaskController::class, 'selectedTemplate'])->name('common.selected.templates');
    Route::get('/template-ajax-filter', [TaskController::class, 'TemplateAjaxFilter'])->name('common.ajax.templates.filter');
    Route::get('/complete/template-ajax-filter', [TaskController::class, 'completedTemplateAjaxFilter'])->name('common.complete.template.filter');

    Route::get('/read-notification', [TaskController::class, 'readNotification'])->name('common.read.message');
    Route::get('/who-get-dropdowns', [OnboardingProcessController::class, 'whoGetDropdowns'])->name('who.get.dropdowns');
    Route::get('/who-get-all-dropdowns', [OnboardingProcessController::class, 'whoGetAllDropdowns'])->name('who.get.all.dropdowns');
    Route::delete('/ip-history/delete/{id}', [TaskController::class, 'ipHistoryDelete'])->name('common.ip.history.destroy');
    Route::get('/who-get-insurance-allocation', [OnboardingProcessController::class, 'insuranceAllocation'])->name('common.insurance.allocation.data');
    Route::get('/who-get-account-allocation', [OnboardingProcessController::class, 'accountAllocation'])->name('common.account.allocation.data');

    // onboarding
    Route::post('/client/basic-information/store/', [OnboardingProcessController::class, 'basicInformationStore'])->name('onboarding.basic.information.store');
    Route::post('/client/trust-assets/store/', [OnboardingProcessController::class, 'trustAssetsStore'])->name('onboarding.trust.assets.store');
    Route::post('/client/liabilities/store', [OnboardingProcessController::class, 'liabilitiesStore'])->name('onboarding.liabilities.store');
    Route::post('/client/who-get-what/store', [OnboardingProcessController::class, 'whoGetWhatStore'])->name('whoget.what.store');
    Route::post('/client/team-build/store', [OnboardingProcessController::class, 'TeamBuildStore'])->name('teambuild.what.store');
    Route::post('/client/advance-directives/store', [OnboardingProcessController::class, 'advanceDirectivesStore'])->name('advance.directives.store');
    Route::post('/client/special-consideration/store', [OnboardingProcessController::class, 'spacialConsiderationStore'])->name('spacial.sonsideration.store');
    Route::get('/pdf-print', [PdfController::class, 'print'])->name('pdf.print');
    Route::get('/generate-word/{id}/{case_id}/{povit_id}', [WordExportController::class, 'generateWordFile'])->name('common.word.generate');

    Route::post('/asset/store', [OnboardingProcessController::class, 'trustAssetStore'])->name('add.trust.assets');
    Route::get('/edit/store/{id}/{type}', [OnboardingProcessController::class, 'trustAssetEdit'])->name('edit.trust.asset');
    Route::get('/view/store/{id}/{type}', [OnboardingProcessController::class, 'trustAssetView'])->name('view.trust.asset');
    Route::post('/asset/update', [OnboardingProcessController::class, 'trustAssetUpdate'])->name('update.trust.assets');
    Route::delete('asset-delete/{id}/{type}', [OnboardingProcessController::class, 'trustAssetDelete'])->name('delete.trust.assets');
    Route::delete('ajax/asset-delete/{id}/{type}', [OnboardingProcessController::class, 'trustAssetDeleteAjax'])->name('ajax.delete.trust.assets');

    Route::delete('ajax/liability-delete/{id}', [OnboardingProcessController::class, 'liabilitiesDeleteAjax'])->name('ajax.delete.liabilities');

    Route::delete('settlor-delete/{id}/', [OnboardingProcessController::class, 'SettlorDelete'])->name('delete.settlor');

    Route::delete('banificiary-delete/{id}/', [OnboardingProcessController::class, 'banificiaryDelete'])->name('delete.basic.banificiary');

    Route::get('client-case-list/{id}/', [CaseController::class, 'clientCaseList'])->name('common.case.list');

    //   Route::get('/estate/assets/dropdown/{type}', [OnboardingProcessController::class, 'EstateAssetsDropdown'])->name('estate.assets.dropdown');
    Route::get('/selected/realestate/store', [OnboardingProcessController::class, 'selectedRealEstateStore'])->name('selected.realestate.store');
    Route::get('/selected/business/store', [OnboardingProcessController::class, 'selectedBusinessStore'])->name('selected.business.store');
    Route::get('/selected/insurance/store', [OnboardingProcessController::class, 'selectedInsuranceStore'])->name('selected.insurance.store');
    Route::get('/selected/financial/store', [OnboardingProcessController::class, 'selectedFinancialStore'])->name('selected.financial.store');

    Route::get('/whoget/realestate/update', [OnboardingProcessController::class, 'whogetRealestateUpdate'])->name('whoget.realestate.update');
    Route::get('/whoget/business/update', [OnboardingProcessController::class, 'whogetBusinessUpdate'])->name('whoget.business.update');
    Route::get('/whoget/insurance/update', [OnboardingProcessController::class, 'whogetInsuranceUpdate'])->name('whoget.insurance.update');
    Route::get('/whoget/financial/update', [OnboardingProcessController::class, 'whogetFinancialUpdate'])->name('whoget.financial.update');
    Route::get('/whoget/new/beneficiary-form', [OnboardingProcessController::class, 'whoGetNewBeneficiaryForm'])->name('whoget.new.beneficiary');
    Route::post('/whoget/new/beneficiary', [OnboardingProcessController::class, 'whoGetNewBeneficiary'])->name('whoget.add.new.beneficiary');
    //tooltip show
    Route::get('/tooltip-view/{id}', [TaskController::class, 'tooltipview'])->name('common.tooltip.view');

    //Data list routs
    Route::get('/fetch-names', [DatalistController::class, 'spouseNames'])->name('spouse.names.list');
    Route::get('/what-entity-own', [DatalistController::class, 'whatEntityOwn'])->name('what.entity.own');
    Route::get('/who-should-received', [DatalistController::class, 'whoShouldReceived'])->name('who.received.list');
    Route::get('/contingent-beneficiary', [DatalistController::class, 'contingentBeneficiary'])->name('contingent.beneficiary.list');
    Route::get('/recently-trustees-list', [DatalistController::class, 'recentlyTrusteesList'])->name('recently.trustees.list');
    Route::get('/recently-executor-list', [DatalistController::class, 'recentlyExecutorList'])->name('recently.executor.list');
    Route::get('/recently-guardian-list', [DatalistController::class, 'recentlyGuardianList'])->name('recently.guardian.list');
    Route::get('/recently-health-agent-list', [DatalistController::class, 'recentlyHealthCareAgentList'])->name('recently.health.agent.list');
    Route::get('/recently-financial-agent-list', [DatalistController::class, 'recentlyFinancialAgentList'])->name('recently.financial.agent.list');
});

require __DIR__ . '/auth.php';
Route::post('/promotional/email', [OnboardingProcessController::class, 'promotionalStore'])->name('promotional.email.store');
Route::post('/subscribe', [HomeController::class, 'subscribe'])->name('subscriber.email.store')->middleware('throttle:3,1');

//Docusign
Route::get('docusign', [DocusignController::class, 'index'])->name('docusign');
Route::get('connect-docusign', [DocusignController::class, 'connectDocusign'])->name('connect.docusign');
Route::get('docusign/callback', [DocusignController::class, 'callback'])->name('docusign.callback');
Route::get('sign-document', [DocusignController::class, 'signDocument'])->name('docusign.sign');

//Calendly
Route::get('/calendly/events', [CalendlyController::class, 'getCalendlyEvents']);
Route::get('/create-event', [CalendlyController::class, 'createEvent']);
Route::get('/open-calendly/{type}', [CalendlyController::class, 'openCalendlyForm'])->name('calendly.index');
Route::get('/fetch-events', [CalendlyController::class, 'fetchAndStoreEvents'])->name('events.fetch');
Route::post('/submit-fetch-events', [CalendlyController::class, 'fetchAndStoreEvents'])->name('events.submitFetch');

Route::get('/client/register', function () {
    return view('client.auth.register');
})->name('clientregister');

Route::get('/client/package/{id}', function () {

    return view('client.auth.package');
})->name('clientpackage');
Route::get('/get_main_coupon/{code}/{type}', [PaypalController::class, 'getMainCouponDetails'])->name('getMainCouponDiscount');
Route::get('/reset_discount_session', [PaypalController::class, 'ResetDiscountSession'])->name('ResetDiscountSession');
Route::get('/subscription_cron_job', [PaypalController::class, 'paymentTransactionCronJob'])->name('SubscriptionTransactionDetails.get');

Route::post('/affirm/confirm', [PaymentController::class, 'affirmConfirm'])->name('affirm.confirm');
Route::get('/affirm/cancel', [PaymentController::class, 'affirmCancel'])->name('affirm.cancel');
Route::post('/payment/intent', [PaymentController::class, 'storePaymentIntent'])->name('payment.store-intent');
Route::get('/payment/intent/{token}', [PaymentController::class, 'getPaymentIntent'])->name('payment.get-intent');

// Stripe

Route::get('/client/subscribe_payment', [PaymentController::class, 'CreatePayment'])->name('PaymentSubscribe.Client');
Route::get('/client/subscribe_payment_buttons', [PaymentController::class, 'subscribeButtons'])->name('PaymentSubscribeButtons.Client');
Route::get('/client/subscribe_payment_success/{package_id}/{type}/{sub_id}', [PaymentController::class, 'PaymentSuccess'])->name('PaymentSubscribeSuccess.Client');
Route::get('/client/subscribe_payment_failed/{id}', [PaymentController::class, 'PaymentFailed'])->name('PaymentSubscribeFailed.Client');

Route::get('/client/change_subscription_plan', [PaymentController::class, 'ChangePlanPayment'])->name('ChangePlanSubscription.Client');

Route::get('/client/payment/installment/{id}/{price}/{package}/{package_id}', [PaypalController::class, 'createPayment'])->name('clientPayments');

// Route::get('/client/payment/{id}/{price}/{package}/{package_id}',[PaypalController::class,'createPayment'])->name('clientPayment');
Route::get('/client/payment/success/{id}/{package}/{package_name}', [PaypalController::class, 'executePayment'])->name('clientPaymentSuccess');
// Route::get('/client/payment/Installment/{id}/{price}/{package}/{package_id}',[PaypalController::class,'InstallmentCreate'])->name('clientPaymentInstallment');
Route::get('/client/payment/installment/success/{id}/{package}', [PaypalController::class, 'InstallmentSuccess'])->name('clientPaymentInstallmentSuccess');
Route::get('/client/payment/failed/{id}', [PaypalController::class, 'paymentFailed'])->name('clientPaymentFailed');
Route::get('/client/payment/installment/failed/{id}', [StripeInstallmentController::class, 'paymentInstallmentFailed'])->name('clientPaymentInstallmentFailed');
Route::post('/client/ajax/payment_subscription', [PaypalController::class, 'mainSubscription'])->name('clientPaymentAjax');
Route::post('/client/ajax/trust_maximizer_payment_subscription', [PaypalController::class, 'TrustMaximizerSubscription'])->name('TrustMaximizerClientPaymentAjax');

Route::get('/assetscount/{email}', [OnboardingProcessController::class, 'estateAssetsCount'])->name('estate.count');
Route::get('/liabilities', [OnboardingProcessController::class, 'LiabilityCount'])->name('liability.count');
// onboarding
Route::get('/client/onboarding', function () {

    return view('client.onboarding.Process');
})->name('onbordingprocess');

Route::get('/client/dashboar/EstateDetails', function () {

    return view('client.dashboard.EstateDetails');
})->name('client.EstateDetails');

Route::get('/dropbox-access-token', function () {

    getDropboxAuthAccessToken();

    // Storage::disk('dropbox')->put('test.txt', 'Hello Dropbox!');

    // $content = Storage::disk('dropbox')->get('test.txt');
    // dd($content);

    return 'File uploaded to Dropbox!';
});
Route::get('/dropbox-refresh-token', function () {

    getDropboxRefreshAccessToken();
});

Route::get('/gavel-docuemtns', [GavelController::class, 'GavelDocuments'])->name('generate.documents.gavel');
Route::delete('delete-gavel-document/{id}', [GavelController::class, 'GavelDocumentDelete'])->name('delete.gavel.document')->middleware('auth');
Route::post('change-gavel-document/status', [GavelController::class, 'GavelDocumentStatus'])->name('change.gavel.document.status')->middleware('auth');
Route::post('bulk-gavel-document/status', [GavelController::class, 'bulkGavelDocumentStatus'])->name('change.bulk.gavel.document.status')->middleware('auth');
Route::get('/gavel/document/download/{id}', [GavelController::class, 'downloadGavelDocument'])->name('gavel.document.download')->middleware('auth');
Route::get('/force-download/{fileName}', [DocumentController::class, 'forceDownload'])->name('dropbox.force.download')->middleware('auth');
