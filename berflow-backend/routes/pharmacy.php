<?php

use App\Http\Controllers\Pharmacy\AffiliatedHospitalController;
use App\Http\Controllers\Pharmacy\CommunicationController;
use App\Http\Controllers\Pharmacy\DashboardController;
use App\Http\Controllers\Pharmacy\FrequentlyAskedQuestionController;
use App\Http\Controllers\Pharmacy\PrescriptionController;
use App\Http\Controllers\Pharmacy\ProfileController;
use App\Http\Controllers\Pharmacy\SubscriptionController;

Route::prefix('pharmacy')->name('pharmacy.')->middleware(['auth', 'role:pharmacy'])->group(function () {
    Route::middleware('subscription:pharmacy')->group(function () {
        // Route::view('/dashboard', 'pharmacy.dashboard.index')->name('dashboard');
        Route::prefix('dashboard')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
            Route::get('/yearly-data/{year}', [DashboardController::class, 'getYearlyData'])
                ->name('dashboard.yearly-data');
        });

        $resources = [
            // 'affliated-hospital' => 'affliated_hospitals',
            'communication' => 'communication',
            // 'prescription'       => 'prescriptions',
            'faqs'          => 'faqs',
            // 'profile'            => 'profile',
        ];

        foreach ($resources as $key => $folder) {
            if ($key === 'faqs') {
                Route::view("/{$key}-listing", "pharmacy.{$folder}.index")->name("{$key}.index");
            } else {
                Route::view("/{$key}-listing", "pharmacy.{$folder}.listing")->name("{$key}.listing");
            }
            // Route::view("/{$key}-listing", "pharmacy.{$folder}.index")->name("{$key}.listing");
            Route::view("/{$key}-view", "pharmacy.{$folder}.view")->name("{$key}.view");
        }

        Route::prefix('profile')->group(function () {

            Route::get('/profile-view', [ProfileController::class, 'view'])->name('profile.view');

            Route::post('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');

            Route::post('/profile/update/image', [ProfileController::class, 'profileImageUpdate'])->name('profile.update.image');

            Route::post('/profile/change/password', [ProfileController::class, 'profileChangePassword'])->name('profile.change.password');

            Route::post('/profile/save/site', [ProfileController::class, 'storeSite'])->name('profile.store-site');

            Route::post('/update/site/status/{id}', [ProfileController::class, 'updateSiteStatus']);
        });

        Route::prefix('/prescription')->name('prescription.')->group(function () {

            Route::get('/prescription-listing', [PrescriptionController::class, 'index'])->name('listing');

            Route::get('/prescription-view/{appointment}', [PrescriptionController::class, 'view'])->name('view');

            Route::post('/prescription-update-status', [PrescriptionController::class, 'updateStatus'])->name('update');

            Route::post('/prescription-update-bill', [PrescriptionController::class, 'updateBill'])->name('updateBill');

        });

        Route::prefix('/affiliated-hospitals')->name('affiliated-hospitals.')->group(function () {

            Route::get('/affiliated-hospitals', [AffiliatedHospitalController::class, 'index'])->name('index');

            Route::get('/view-affiliated-hospital/{id}', [AffiliatedHospitalController::class, 'viewHospital'])->name('view-hospital');

            Route::get('/view-affiliated-doctor/{id}', [AffiliatedHospitalController::class, 'viewDoctor'])->name('view-doctor');

            Route::post('/store', [AffiliatedHospitalController::class, 'store'])->name('store');

        });

        Route::prefix('communication')->name('communication.')->group(function () {

            Route::get('/', [CommunicationController::class, 'index'])->name('index');

            Route::post('/{conversation}', [CommunicationController::class, 'reply'])->name('reply');

            Route::get('/attachment/{id}', [CommunicationController::class, 'download'])->name('download');

            Route::get('/initiate/{id}', [CommunicationController::class, 'initializeChat'])->name('initiate');

            Route::put('/initiate-new-chat', [CommunicationController::class, 'initializeChat'])->name('initiate-new-chat');
        });

        Route::prefix('faqs')->name('faqs.')->group(function () {
            Route::match(['get', 'post'], '/', [FrequentlyAskedQuestionController::class, 'index'])
                ->name('index');
            Route::post('/store', [FrequentlyAskedQuestionController::class, 'store'])
                ->name('store');
        });

        Route::delete('affiliated-hospitals/{id}', [AffiliatedHospitalController::class, 'destroy'])
            ->name('affiliated-hospitals.destroy');

    });

    Route::get('/subscription/plans', [SubscriptionController::class, 'plans'])
        ->name('subscription.plans');
    Route::post('/subscription/process', [SubscriptionController::class, 'processPayment'])->name('subscription.process');
    Route::post('/subscription/cancel', [SubscriptionController::class, 'cancel'])->name('subscription.cancel');
});
