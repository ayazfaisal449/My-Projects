<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Settings\SettingController;
use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Dashboard\DashboardController;
use App\Http\Controllers\Api\EmployeeManagement\LeaveApplicationController;


Route::middleware('guest:sanctum')->group(function () {
    Route::post('/login', [LoginController::class, 'store']);
    Route::controller(ForgotPasswordController::class)->group(function () {
        Route::post('/forgot-password', 'store');
        Route::post('/verify-otp', 'verifyOtp');
        Route::post('/resend-otp', 'resendOTP');
        Route::post('/reset-password', 'resetPassword');
    });
});

Route::middleware('auth:sanctum')->group(function () {
    Route::controller(DashboardController::class)->group(function () {
        Route::get('/attendance', 'attendance');
        Route::post('/clock-in', 'clockIn');
        Route::post('/clock-out', 'clockOut');
        Route::get('/attendance-history', 'attendanceHistory');
    });
    Route::controller(LeaveApplicationController::class)->group(function () {
        Route::get('/leave-applications', 'index');
        Route::post('/leave-applications', 'store');
        Route::get('/leave-types', 'leaveTypes');
        Route::get('/accrual_history', 'accrualHistory');
    });

    Route::controller(SettingController::class)->group(function () {
        Route::get('/user', 'index');
        Route::post('/user/personal-information', 'store');
        Route::get('/employment-detail', 'employmentDetail');
        Route::post('/bank-detail', 'bankDetail');
    });
    Route::post('/logout', [LoginController::class, 'logout']);
});