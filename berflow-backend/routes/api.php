<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\v1\PatientsController;
use App\Http\Controllers\Api\v1\Auth\AuthController;
use Illuminate\Http\Request;

    Route::post('auth/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('v1/patient_context/{id}', [PatientsController::class, 'view']);
    });

