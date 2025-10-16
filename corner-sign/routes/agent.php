<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Agent\Chat\ChatController;
use App\Http\Controllers\OneSignalWebhookController;
use App\Http\Controllers\TestNotificationController;
use App\Http\Controllers\Agent\Order\OrderController;
use App\Http\Controllers\Agent\Payment\PaypalController;
use App\Http\Controllers\Agent\Setting\SettingsController;
use App\Http\Controllers\Agent\TermAndConditionController;
use App\Http\Controllers\Agent\Dashboard\DashboardController;
use App\Http\Controllers\Agent\Payment\StripePaymentController;
use App\Http\Controllers\APIs\Notifications\NotificationController;


/*
|--------------------------------------------------------------------------
| Agent Portal Route
|--------------------------------------------------------------------------
*/

Route::group(['prefix' => 'agent', 'middleware' => ['agent']], function () {

    //Dashboard
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'dashboard'])->name('agent.dashboard');
        Route::get('sign/charges', [DashboardController::class, 'placementPricing'])->name('agent.dashboard.placement.pricing');
    });

    //Orders
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'orders'])->name('agent.orders');
        Route::post('review/detail', [OrderController::class, 'ordersReviewDetail'])->name('agent.orders.review.detail');
        Route::post('promo/code/add', [OrderController::class, 'promoCodeAdd'])->name('agent.orders.promo.code.add');
        Route::post('promo/code/remove', [OrderController::class, 'promoCodeRemove'])->name('agent.orders.promo.code.remove');
        Route::get('create', [OrderController::class, 'ordersCreate'])->name('agent.orders.create');
        Route::post('transfer/payment/generate/order', [OrderController::class, 'transferPaymentGenerateOrder'])->name('agent.orders.transfer.payment.generate.order');
        Route::get('detail/{id}', [OrderController::class, 'ordersDetail'])->name('agent.orders.detail');
        Route::post('/orders/{order}/approve-or-complete', [OrderController::class, 'approveOrComplete'])
            ->name('orders.approve-or-complete');
        Route::get('edit/{id}', [OrderController::class, 'ordersEdit'])->name('agent.orders.edit');
        Route::post('update', [OrderController::class, 'ordersUpdate'])->name('agent.orders.update');
        Route::get('cancel/{id}', [OrderController::class, 'ordersCancel'])->name('admin.orders.cancel');
        Route::get('cancel/penalty/{id}', [OrderController::class, 'ordersCancelPenalty'])->name('admin.orders.cancel.penalty');
        Route::get('cancel/penalty/payment/{id}', [OrderController::class, 'ordersCancelPenaltyPayment'])->name('admin.orders.cancel.penalty.payment');
        Route::delete('delete/{id}', [OrderController::class, 'ordersDelete'])->name('admin.orders.delete');
    });

    //Chat
    Route::prefix('chat')->group(function () {
        Route::get('/', [ChatController::class, 'chat'])->name('agent.chat');
        Route::get('connected-drivers', [ChatController::class, 'getConnectedDrivers'])->name('agent.chat.connected.drivers');
        Route::post('fetch-messages', [ChatController::class, 'fetchMessages'])->name('agent.chat.fetch.messages');
        Route::post('send-message', [ChatController::class, 'sendMessage'])->name('agent.chat.send.message');
    });

    //Settings
    Route::prefix('settings')->group(function () {
        Route::get('/', [SettingsController::class, 'settings'])->name('agent.settings');

        //Profile Information
        Route::prefix('profile')->group(function () {
            Route::post('update', [SettingsController::class, 'profileUpdate'])->name('agent.setting.update.profile');
            Route::post('image/update', [SettingsController::class, 'profileImageUpdate'])->name('agent.setting.update.profile.image');
        });

        //Update Password
        Route::post('change/password', [SettingsController::class, 'changeProfilePassword'])->name('agent.setting.change.profile.password');

        //Payment Method Information
        Route::prefix('payment/method')->group(function () {
            Route::post('get', [SettingsController::class, 'paymentMethodGet'])->name('agent.setting.get.payment.method');

            // Get SetupIntent (needed for confirming card setup)
            Route::get('stripe/setup/intent', [StripePaymentController::class, 'createSetupIntent'])->name('stripe.setupIntent');

            // Save card to Stripe and link to customer
            Route::post('stripe/save/card', [StripePaymentController::class, 'saveCard'])->name('stripe.saveCard');

            Route::post('update', [SettingsController::class, 'paymentMethodUpdate'])->name('agent.setting.update.payment.method');

            // Paypal routes 
            Route::post('paypal/create', [PaypalController::class, 'createPayment'])->name('paypal.create');
            Route::get('paypal/success', [PaypalController::class, 'success'])->name('paypal.success');
            Route::get('paypal/cancel', [PaypalController::class, 'cancel'])->name('paypal.cancel');
        });
    });

    //Notifications
    // Route::post('/onesignal/webhook', [OneSignalWebhookController::class, 'handleDelivery']);
    Route::prefix('notifications')->group(function () {
        // Single Notification
        Route::post('test/send', [TestNotificationController::class, 'testNotification'])
            ->name('agent.notifications.test.send');

        // Bulk Notifications
        Route::post('test/bulk-send', [TestNotificationController::class, 'testBulkNotification'])
            ->name('agent.notifications.test.bulk-send');

        // Check Status
        Route::get('test/status/{id}', [TestNotificationController::class, 'getNotificationStatus'])
            ->name('agent.notifications.test.status');

        // Email-based Notification
        Route::post('test/send-by-email', [TestNotificationController::class, 'testNotificationByEmail'])
            ->name('agent.notifications.test.send-by-email');

        // Bulk Email Notifications
        Route::post('test/bulk-send-by-emails', [TestNotificationController::class, 'testBulkNotificationByEmails'])
            ->name('agent.notifications.test.bulk-send-by-emails');

        //Notifications Section
        Route::get('listing', [NotificationController::class, 'listing'])->name('notifications.listing');
        Route::post('{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
        Route::get('recent', [NotificationController::class, 'getRecentNotifications'])->name('notifications.recent');
        Route::get('unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
        Route::delete('{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    });

    Route::post('/verify-subscription', [NotificationController::class, 'verifySubscription']);

    Route::get('/terms',[TermAndConditionController::class,'index'])->withoutMiddleware('agent')->name('terms');
});
