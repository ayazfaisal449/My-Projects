<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\FrequentlyAskedQuestionController;
use App\Http\Controllers\Admin\OwnerController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\PharmacyController;
use App\Http\Controllers\Admin\ProfileController;

Route::prefix('admin')->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::prefix('dashboard')->group(function () {
            Route::get('/', [DashboardController::class, 'index'])
                ->name('dashboard');
            Route::get('/revenue-data', [DashboardController::class, 'revenueData'])
                ->name('dashboard.revenue-data');
        });

        Route::prefix('profile')->name('profile.')->group(function () {
            // Main Profile
            Route::get('/', [ProfileController::class, 'view'])
                ->name('view');
            Route::post('/update', [ProfileController::class, 'updateProfile'])
                ->name('update');
            Route::post('/update/image', [ProfileController::class, 'profileImageUpdate'])
                ->name('update.image');
            Route::post('/change/password', [ProfileController::class, 'profileChangePassword'])
                ->name('change.password');

        });
        Route::prefix('faqs')->name('faqs.')->group(function () {
            Route::get('/', [FrequentlyAskedQuestionController::class, 'index'])->name('index');
            Route::get('/view', [FrequentlyAskedQuestionController::class, 'view'])->name('view');
            Route::post('/store', [FrequentlyAskedQuestionController::class, 'store'])->name('store');
            Route::post('store-response', [FrequentlyAskedQuestionController::class, 'storeResponse'])
                ->name('store-response');
        });

        Route::prefix('owner')->name('owner.')->group(function () {
            Route::get('/', [OwnerController::class, 'index'])->name('index');
            Route::get('/view/{id}', [OwnerController::class, 'view'])->name('view');
            Route::get('/hospitals/{id}', [OwnerController::class, 'hospitalsView'])->name('hospitalsView');

        });

        Route::prefix('doctor')->name('doctor.')->group(function () {
            Route::get('/', [DoctorController::class, 'index'])->name('index');

            Route::get('/view/{id}', [DoctorController::class, 'view'])->name('view');

        });

        Route::prefix('pharmacies')->name('pharmacies.')->group(function () {
            Route::get('/', [PharmacyController::class, 'index'])->name('index');
            Route::get('/view/{id}', [PharmacyController::class, 'view'])->name('view');
        });

        Route::prefix('patients')->name('patients.')->group(function () {
            Route::get('/', [PatientController::class, 'index'])->name('index');
            Route::put('/update-status/{id}', [PatientController::class, 'updateStatus'])->name('status-update');
        });

        $resources = [
            // 'owner'      => 'owners',
            // 'doctor'     => 'doctors',
            // 'pharmacies' => 'pharmacies',
            'patients' => 'patients',
            // 'faqs'       => 'faqs',
            // 'profile'    => 'profile',
        ];

        foreach ($resources as $key => $folder) {
            Route::view("/{$key}-listing", "admin.{$folder}.index")->name("admin.{$key}.listing");

            // Handle view separately (patients has different view naming)
            if ($key === 'patients') {
                Route::view("/patients-view", "admin.patients.view")->name("admin.patients.view");
            } else {
                Route::view("/{$key}-view", "admin.{$folder}.view")->name("admin.{$key}.view");
            }
        }
    });
