<?php

use App\Http\Controllers\client\PaymentController;
use App\Http\Controllers\client\PaypalController;
use App\Http\Controllers\client\StripeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Route::post('subscription_webhook',[StripeController::class,'subscriptionWebhook'])->name('subscriptionWebhook');
Route::post('subscription_webhook',[PaypalController::class,'subscriptionWebhook'])->name('subscriptionWebhook');
Route::post('estate_guard_subscription_webhook',[PaypalController::class,'EstateGuardSubscriptionWebhook'])->name('estateGuardSubscriptionWebhook');
Route::post('/main_subscription_webhook',[PaymentController::class,'PaymentWebhookCompleted'])->name('PaymentWebhookCompleted');

