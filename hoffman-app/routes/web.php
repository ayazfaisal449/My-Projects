<?php

use App\Http\Controllers\Admin\AdminProfile;
use App\Http\Controllers\Admin\AdminSubscriptionController;
use App\Http\Controllers\Admin\AllResultController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\QuestionsImportController;
use App\Http\Controllers\Admin\ReportedQuestionsController as ReportedQuestionsControllerAlias;
use App\Http\Controllers\Client\ClientProfile;
use App\Http\Controllers\Client\MainController;
use App\Http\Controllers\Client\ClientPaymentController;
use App\Http\Controllers\Client\ResultController;
use App\Http\Controllers\Client\SelectTest;
use App\Http\Controllers\Client\TestController;
use App\Http\Controllers\Client\TestResultController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Payment;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\QuestionBankController;
use App\Http\Controllers\Admin\RanksController;
use App\Http\Controllers\Admin\SectionController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\QuestionDetailController;
use Illuminate\Support\Facades\Artisan;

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
// optimize:clear
Route::get('/clear-cache', function () {
    $exitCode = Artisan::call('optimize:clear');
});
Route::get('/', [HomeController::class, 'index'])->name('Home.index');

Route::group(['middleware' => 'auth'], function () {
    Route::group(['prefix' => 'client'], function () {
        Route::resource('/payment', Payment::class);
    });

    Route::get('/dep_ajax', [Payment::class, 'getAjax'])->name('dep.getAjax');

    Route::post('payment/purchase', [Payment::class, 'purchase'])->name(
        'payment.purchase'
    );
});
Route::group(['middleware' => ['auth', 'client']], function () {
    Route::group(['prefix' => 'client'], function () {
        Route::get('/', [MainController::class, 'index'])->name(
            'clientMain.index'
        );

        Route::resource('/clientsub', ClientPaymentController::class);

        Route::get('/select_test', [SelectTest::class, 'index'])->name(
            'selectTest.index'
        );

        Route::get('/select_test_getAjax', [
            SelectTest::class,
            'getAjax',
        ])->name('selectTest.getAjax');

        Route::resource('/take_test', TestController::class);

        Route::resource('/testresults', TestResultController::class);


        Route::resource('/results', ResultController::class);

        Route::resource('clientprofile', ClientProfile::class);

        Route::post('/clientprofileimage', [
            ClientProfile::class,
            'clientprofileimage',
        ])->name('clientprofileimage');
    });
});

Route::group(['middleware' => ['auth', 'admin']], function () {
    Route::group(['prefix' => 'admin'], function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin.index');

        Route::resource('/ranks', RanksController::class);

        Route::resource('/department', DepartmentController::class);

        Route::resource('/section', SectionController::class);

        Route::resource('/questionbank', QuestionBankController::class);

        Route::get('/questionbank/destroy/{id}', [QuestionBankController::class, 'delete'])->name('questionbank.delete');

        Route::resource('/subscriptions', AdminSubscriptionController::class);

        Route::get('/delete_question/{id}',[QuestionDetailController::class, 'destroy'])->name('question.delete');
        Route::get('/getajax', [
            QuestionBankController::class,
            'getajax',
        ])->name('questionbank.getajax');

        Route::resource('/team', TeamController::class);

        Route::get('/statuschangeteam', [
            TeamController::class,
            'statusChange1',
        ])->name('team.statusChange');

        Route::resource('/questiondetail', QuestionDetailController::class);
        Route::get('/questiondetail/ajax/getData', [QuestionDetailController::class,'getData'])->name('questionbank.data');
        Route::get('/questiondetail-view', [QuestionDetailController::class,'questiondetailView'])->name('admin.questiondetail.view');

        Route::resource('/reportedquestions', ReportedQuestionsControllerAlias::class);
        Route::get('/reportedquestions/delete/{id}', [ReportedQuestionsControllerAlias::class,'destroy'])->name('reportedquestions.delete');
        Route::get('/questionbank-edit', [ReportedQuestionsControllerAlias::class, 'questionbankEdit'])->name('questionbank.edit');

        Route::post('questions/import', [
            QuestionsImportController::class,
            'import',
        ])->name('questionsimport.store');

        Route::get('/quesstatuschange', [
            QuestionBankController::class,
            'statusChange',
        ])->name('questionbank.statusChange');

        Route::resource('/client', ClientController::class);

        Route::get('/statuschange', [
            ClientController::class,
            'statusChange',
        ])->name('client.statusChange');

        Route::resource('/allresults', AllResultController::class);
        Route::get('test-model-show', [AllResultController::class, 'testModelShow'])->name('test.model.show');
        Route::resource('/adminprofile', AdminProfile::class);

        Route::post('/adminprofileimage', [
            AdminProfile::class,
            'adminprofileimage',
        ])->name('adminprofileimage');
    });
});
require __DIR__ . '/auth.php';
