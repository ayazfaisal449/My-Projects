<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\APIs\Search\SearchController;
use App\Http\Controllers\APIs\Driver\Order\OrderController;
use App\Http\Controllers\APIs\Guest\Dashboard\DashboardController;
use App\Http\Controllers\APIs\Notifications\NotificationController;

Route::group(['prefix' => 'guest'], function () {

    // Dashboard endpoint
    Route::get('dashboard', [DashboardController::class, 'index']);


});



