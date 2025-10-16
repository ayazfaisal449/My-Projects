<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Supplier\Profile\ProfileController;
use App\Http\Controllers\Supplier\Payments\PaymentController;
use App\Http\Controllers\Supplier\Services\ServiceController;
use App\Http\Controllers\Supplier\Dashboard\DashboardController;

Route::group(['prefix' => 'supplier', 'middleware' => ['supplier']], function () {
    /*---- Dashboards Routes ----*/
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('supplier.dashboard');

    /*---- Payments Routes ----*/
    Route::group(['prefix' => 'services'], function () {
        Route::get('/', [ServiceController::class, 'index'])->name('supplier.service.index');
        Route::get('/details/{id}', [ServiceController::class, 'details'])->name('supplier.service.details');
        Route::post('/update/status', [ServiceController::class, 'updateStatus'])->name('supplier.booking.service.status');
    });

    /*---- Payments Routes ----*/
    Route::group(['prefix' => 'payments'], function () {
        Route::get('/', [PaymentController::class, 'index'])->name('supplier.payments.index');
        Route::get('/details/{id}', [PaymentController::class, 'details'])->name('supplier.payments.details');
        Route::post('/confirm-payemnt', [PaymentController::class, 'confirmPayment'])->name('supplier.payments.confirm.payment');
    });

    /*---- Supplier Setting Routes ----*/
    Route::group(['prefix' => 'settings'], function () {
        Route::group(['prefix' => 'profile'], function () {
            Route::get('view', [ProfileController::class, 'profile'])->name('supplier.profile.view');
            Route::get('edit', [ProfileController::class, 'profileEdit'])->name('supplier.profile.edit');
            Route::post('update', [ProfileController::class, 'profileUpdate'])->name('supplier.profile.update');
            Route::post('image/update', [ProfileController::class, 'profileImageUpdate'])->name('supplier.setting.update.profile.image');
            Route::post('change/password', [ProfileController::class, 'profileChangePassword'])->name('supplier.profile.change.password.udpate');
        });
    });
});
