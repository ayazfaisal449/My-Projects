<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\APIs\Chat\ChatController;
use App\Http\Controllers\APIs\Search\SearchController;
use App\Http\Controllers\APIs\Driver\Order\OrderController;
use App\Http\Controllers\APIs\Driver\Order\DetailController;
use App\Http\Controllers\APIs\Driver\Order\StatusController;
use App\Http\Controllers\APIs\Driver\Setting\SettingsController;
use App\Http\Controllers\APIs\Driver\Dashboard\DashboardController;
use App\Http\Controllers\APIs\Notifications\NotificationController;

/*
|--------------------------------------------------------------------------
| Agent API Routes
|--------------------------------------------------------------------------
*/

// Publicly accessible guide video route (no auth required)
Route::get('driver/guide-video', [DashboardController::class, 'getDriverGuide']);

Route::group(['middleware' => ['auth:api'], 'prefix' => 'driver'], function () {

    // Driver API routes
    // Dashboard endpoint
    Route::get('dashboard', [DashboardController::class, 'index']);

    // Order endpoints
    Route::prefix('orders')->group(function () {

        // get accepted orders
        Route::get('accepted', [OrderController::class, 'getAcceptedOrders']);
        // get Active Orders
        Route::get('active', [OrderController::class, 'getActiveOrders']);
        // get History
        Route::get('history', [OrderController::class, 'getHistory']);


        // Detail of a specific order
        Route::get('{order}', [DetailController::class, 'show']);
        // Update Request Status
        Route::post('status', [StatusController::class, 'update']);
        // Update Order Status
        Route::post('order/status', [StatusController::class, 'updateOrderStatus']);
        // Cancel order penalty check and payment
        Route::post('cancel/penalty/check', [OrderController::class, 'ordersCancelPenaltyCheck']);
        Route::post('cancel/penalty/payment', [OrderController::class, 'ordersCancelPenaltyPayment']);
        Route::post('cancel', [OrderController::class, 'ordersCancel']);
    });

    //Chat
    Route::prefix('chat')->group(function () {
        Route::get('connections', [ChatController::class, 'getConnectedUsers']);
        Route::post('send', [ChatController::class, 'sendMessage']);
        Route::get('fetch/{orderId}', [ChatController::class, 'fetchMessages']);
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
            Route::post('history', [SettingsController::class, 'paymentHistory']);
        });

        //Feedback Information
        Route::prefix('feedback')->group(function () {
            Route::get('get', [SettingsController::class, 'feedback']);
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



