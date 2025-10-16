<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Client API Routes
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => ['auth:api'], 'prefix' => 'value'], function () {
    Route::post('encrypt', [\App\Http\Controllers\APIs\Encryption\EncryptDecryptController::class, 'encrypt']);
    Route::post('decrypt', [\App\Http\Controllers\APIs\Encryption\EncryptDecryptController::class, 'decrypt']);
});
