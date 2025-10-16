<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;

Route::middleware('guest')->group(function () {

    Route::prefix('admin')->group(function () {
        Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('admin.login');
        Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('admin.password.request');
    });

    Route::prefix('agent')->group(function () {
        Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('agent.login');
        Route::get('sign/up', [RegisteredUserController::class, 'create'])->name('sign.up');
        Route::post('sign/up/save', [RegisteredUserController::class, 'signUpSave'])->name('sign.up.save');
        Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('agent.password.request');
        
        // Social Logins
        Route::prefix('social')->controller(SocialiteController::class)->group(function() {
            Route::get('{provider}', 'redirect')->name('social.provider');
            Route::match(['get', 'post'], '{provider}/callback', 'callback')->name('social.callback');
        });
    });

    Route::post('register', [RegisteredUserController::class, 'store']);
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
    Route::get('password/success/{email}/{password}', [NewPasswordController::class, 'resetPasswordSuccess'])->name('password.reset.success');
    Route::get('magically/login/{email}/{password}', [NewPasswordController::class, 'magicallyLogin'])->name('password.reset.magically.login');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});
