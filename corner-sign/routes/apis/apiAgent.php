<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\APIs\Chat\ChatController;
use App\Http\Controllers\APIs\Search\SearchController;
use App\Http\Controllers\APIs\Agent\Order\OrderController;
use App\Http\Controllers\APIs\Agent\Setting\SettingsController;
use App\Http\Controllers\APIs\Agent\Dashboard\DashboardController;
use App\Http\Controllers\APIs\Notifications\NotificationController;
use App\Http\Controllers\APIs\Agent\PlacementPricing\PlacementPricingController;

/*
|--------------------------------------------------------------------------
| Agent API Routes
|--------------------------------------------------------------------------
*/

// Publicly accessible guide video route (no auth required)
Route::get('agent/guide-video', [DashboardController::class, 'getAgentGuide']);

Route::group(['middleware' => ['auth:api'], 'prefix' => 'agent'], function () {
    //Dashboard
    Route::get('dashboard', [DashboardController::class, 'dashboard']);

    //Orders
    Route::prefix('orders')->group(function () {
        Route::get('list', [OrderController::class, 'orders']);
        Route::get('times', [OrderController::class, 'orderTime']);
        Route::get('signs', [OrderController::class, 'signsValue']);
        Route::post('review', [OrderController::class, 'ordersReviewDetail']);
        Route::get('payment/methods', [OrderController::class, 'paymentMethod']);
        Route::post('promo/code/add', [OrderController::class, 'promoCodeAdd']);
        Route::post('promo/code/remove', [OrderController::class, 'promoCodeRemove']);
        Route::post('transfer/payment/generate/order', [OrderController::class, 'transferPaymentGenerateOrder']);
        Route::post('edit', [OrderController::class, 'ordersEdit']);
        Route::post('update', [OrderController::class, 'ordersUpdate']);
        Route::post('details', [OrderController::class, 'ordersDetail']);
        Route::post('approve', [OrderController::class, 'approval']);
        Route::post('review-order', [OrderController::class, 'review']);
        Route::post('cancel/penalty/check', [OrderController::class, 'ordersCancelPenaltyCheck']);
        Route::post('cancel/penalty/payment', [OrderController::class, 'ordersCancelPenaltyPayment']);
        Route::post('cancel', [OrderController::class, 'ordersCancel']);
        Route::post('delete', [OrderController::class, 'ordersDelete']);
    });

    //Chat
    Route::prefix('chat')->group(function () {
        Route::get('connections', [ChatController::class, 'getConnectedUsers']);
        Route::post('send', [ChatController::class, 'sendMessage']);
        Route::get('fetch/{orderId}', [ChatController::class, 'fetchMessages']);
    });

    // Placement Pricing
    Route::prefix('placement')->group(function () {
        Route::get('pricing', [PlacementPricingController::class, 'getPlacementPricing']);
    });
    //Settings
    Route::prefix('settings')->group(function () {

        //Profile Information
        Route::prefix('profile')->group(function () {
            Route::get('/', [SettingsController::class, 'profileGet']);
            Route::post('update', [SettingsController::class, 'profileUpdate']);
            Route::post('image/update', [SettingsController::class, 'profileImageUpdate']);
        });

        //Update Password
        Route::post('change/password', [SettingsController::class, 'changeProfilePassword']);

        //Payment Method Information
        Route::prefix('payment/method')->group(function () {
            Route::post('get', [SettingsController::class, 'paymentMethodGet']);
            Route::get('stripe/setup/intent', [SettingsController::class, 'getStripeSetupIntent']);
            Route::post('stripe/save/card', [SettingsController::class, 'saveStripeCard']); // Save card to Stripe and link to customer
            Route::post('update', [SettingsController::class, 'paymentMethodUpdate']);
        });
    });

    /*/:::::::::::::::::: Test Notification API ::::::::::::::::::/*/
    Route::prefix('test')->group(function () {
        Route::post('notification', [\App\Http\Controllers\TestNotificationController::class, 'testNotification']);
        Route::post('bulk-notification', [\App\Http\Controllers\TestNotificationController::class, 'testBulkNotification']);
        Route::get('notification/{id}/status', [\App\Http\Controllers\TestNotificationController::class, 'getNotificationStatus']);
        Route::post('notification-by-email', [\App\Http\Controllers\TestNotificationController::class, 'testNotificationByEmail']);
        Route::post('bulk-notification-by-emails', [\App\Http\Controllers\TestNotificationController::class, 'testBulkNotificationByEmails']);
    });

    /*/:::::::::::::::::: List of Notification API ::::::::::::::::::/*/
    Route::get('/notifications', [NotificationController::class, 'index']);

    /*/:::::::::::::::::: Search API ::::::::::::::::::/*/
    Route::prefix('search')->group(function () {
        Route::get('orders', [SearchController::class, 'searchOrders']);
    });
});
