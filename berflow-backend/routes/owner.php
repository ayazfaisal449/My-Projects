<?php
use App\Http\Controllers\Owner\CommunicationController;
use App\Http\Controllers\Owner\DashboardController;
use App\Http\Controllers\Owner\FrequentlyAskedQuestionController;
use App\Http\Controllers\Owner\HospitalController;
use App\Http\Controllers\Owner\ProfileController;
use App\Http\Controllers\Owner\SubscriptionController;
use Illuminate\Support\Facades\Route;

Route::prefix('owner')->middleware(['auth', 'role:owner'])->group(function () {
    Route::middleware('subscription:owner')->group(function () {

        Route::get('/profile', [ProfileController::class, 'view'])->name('owner.profile.view');

        Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('owner.profile.update');

        Route::post('/profile/update/image', [ProfileController::class, 'profileImageUpdate'])->name('owner.profile.update.image');

        Route::post('/profile/change/password', [ProfileController::class, 'profileChangePassword'])->name('owner.profile.change.password');

        // hospital module
        Route::get('/hospitals', [HospitalController::class, 'index'])->name('owner.hospitals.index');

        Route::get('/hospitals/view/{encryptedId}', [HospitalController::class, 'view'])->name('owner.hospitals.view');

        Route::post('/hospitals/store', [HospitalController::class, 'store'])->name('owner.hospitals.store');

        Route::get('/hospitals/doctor/{encryptedId}', [HospitalController::class, 'viewDoctor'])->name('owner.hospitals.doctor.view');

        Route::delete('/hospitals/doctors/delete/{encryptedId}', [HospitalController::class, 'doctorDestory'])->name('owner.hospitals.doctors.delete');

        Route::get('/hospitals/{id}/tab/{tab}', [HospitalController::class, 'loadTabData'])->name('owner.hospitals.tab.data');

        Route::get('/hospitals/appointments/{id}', [HospitalController::class, 'getFilteredAppointments'])->name('owner.hospitals.appointments');

        // Route::view('/dashboard', 'owner.dashboard.index')->name('owner.dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('owner.dashboard');
        // Route::get('/dashboard/filter', [DashboardController::class, 'filter'])->name('owner.dashboard.filter');
        Route::get('/dashboard/filter-appointments', [DashboardController::class, 'filterAppointments'])->name('owner.dashboard.filter-appointments');

        Route::prefix('communication')->name('owner.communication.')->group(function () {

            Route::get('/', [CommunicationController::class, 'index'])->name('index');

            Route::post('/{conversation}', [CommunicationController::class, 'reply'])->name('reply');

            Route::get('/attachment/{id}', [CommunicationController::class, 'download'])->name('download');

            Route::get('/initiate/{id}', [CommunicationController::class, 'initializeChat'])->name('initiate');

            Route::put('/initiate-new-chat', [CommunicationController::class, 'initializeChat'])->name('initiate-new-chat');
        });

        // faqs
        Route::match(['get', 'post'], '/faqs', [FrequentlyAskedQuestionController::class, 'index'])->name('owner.faqs.index');
        Route::post('/faqs/store', [FrequentlyAskedQuestionController::class, 'store'])->name('owner.faqs.store');
    });

    Route::get('/subscription/plans', [SubscriptionController::class, 'plans'])
        ->name('owner.subscription.plans');
    Route::post('/subscription/process', [SubscriptionController::class, 'processPayment'])->name('owner.subscription.process');
    Route::post('/subscription/cancel', [SubscriptionController::class, 'cancel'])->name('owner.subscription.cancel');

    // $resources = [
    //     // 'communication' => 'communication',
    //     // 'faqs'          => 'faqs',
    // ];

    // foreach ($resources as $key => $folder) {

    //     Route::view("/{$key}-listing", "owner.{$folder}.listing")->name("owner.{$key}.listing");

    //     Route::view("/{$key}-view", "owner.{$folder}.view")->name("owner.{$key}.view");
    // }
});
