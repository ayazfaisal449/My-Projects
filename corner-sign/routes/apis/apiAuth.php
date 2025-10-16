<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Agent, Driver Authentication API Routes
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'user'], function () {
    Route::post('login', [\App\Http\Controllers\APIs\Auth\AuthController::class, 'loginUser']);
    Route::post('social/login', [\App\Http\Controllers\APIs\Auth\AuthController::class, 'loginUserSocial']);

    Route::post('register', [\App\Http\Controllers\APIs\Auth\AuthController::class, 'registerUser']);
    Route::post('social/register', [\App\Http\Controllers\APIs\Auth\AuthController::class, 'registerUserSocial']);

    //Social Login/Register
    Route::post('social/info', [\App\Http\Controllers\APIs\Auth\AuthController::class, 'socialInfo']);

    Route::post('forget/password', [\App\Http\Controllers\APIs\Auth\AuthController::class, 'forgetPassword']);
    Route::post('token/verification', [\App\Http\Controllers\APIs\Auth\AuthController::class, 'tokenVerification']);
    Route::post('reset/password', [\App\Http\Controllers\APIs\Auth\AuthController::class, 'resetPassword']);
    Route::get('logout', [\App\Http\Controllers\APIs\Auth\AuthController::class, 'logoutUser'])->middleware('auth:api');
});
