<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OneSignalWebhookController;
use App\Http\Controllers\Admin\Agent\AgentController;
use App\Http\Controllers\Admin\Order\OrderController;
use App\Http\Controllers\Admin\Driver\DriverController;
use App\Http\Controllers\Admin\Setting\SettingsController;
use App\Http\Controllers\Admin\Dashboard\DashboardController;

/*
|--------------------------------------------------------------------------
| Admin Portal Route
|--------------------------------------------------------------------------
*/
Route::group(['prefix' => 'admin', 'middleware' => ['admin']], function () {

    //Dashboard
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
    });

    //Orders
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'orders'])->name('admin.orders');
        Route::get('detail/{id}', [OrderController::class, 'ordersDetail'])->name('admin.orders.detail');
    });

    //Drivers
    Route::prefix('drivers')->group(function () {
        Route::get('/', [DriverController::class, 'drivers'])->name('admin.drivers');
        Route::get('detail/{id}', [DriverController::class, 'driversDetail'])->name('admin.drivers.detail');
        Route::get('edit/{id}', [DriverController::class, 'driversEdit'])->name('admin.drivers.edit');
        Route::post('image/update/{id}', [DriverController::class, 'driversProfileImageUpdate'])->name('admin.drivers.profile.image.update');
        Route::put('update/{id}', [DriverController::class, 'driversUpdate'])->name('admin.drivers.update');
        Route::put('update/status/{id}', [DriverController::class, 'driversUpdateStatus'])->name('admin.drivers.update.status');
        Route::delete('delete/{id}', [DriverController::class, 'driversDelete'])->name('admin.drivers.delete');
    });

    //Agents
    Route::prefix('agents')->group(function () {
        Route::get('/', [AgentController::class, 'agents'])->name('admin.agents');
        Route::get('detail/{id}', [AgentController::class, 'agentsDetail'])->name('admin.agents.detail');
        Route::get('edit/{id}', [AgentController::class, 'agentsEdit'])->name('admin.agents.edit');
        Route::post('image/update/{id}', [AgentController::class, 'agentsProfileImageUpdate'])->name('admin.agents.profile.image.update');
        Route::put('update/{id}', [AgentController::class, 'agentsUpdate'])->name('admin.agents.update');
        Route::put('update/status/{id}', [AgentController::class, 'agentsUpdateStatus'])->name('admin.agents.update.status');
        Route::delete('delete/{id}', [AgentController::class, 'agentsDelete'])->name('admin.agents.delete');
    });

    //Settings
    Route::prefix('settings')->group(function () {
        Route::get('/', [SettingsController::class, 'settings'])->name('admin.settings');

        //Profile Information
        Route::prefix('profile')->group(function () {
            Route::post('update', [SettingsController::class, 'profileUpdate'])->name('admin.setting.update.profile');
            Route::post('image/update', [SettingsController::class, 'profileImageUpdate'])->name('admin.setting.update.profile.image');
        });

        //Update Password
        Route::post('change/password', [SettingsController::class, 'changeProfilePassword'])->name('admin.setting.change.profile.password');

        //Placement Pricing
        Route::prefix('placement/pricing')->group(function () {
            Route::post('save', [SettingsController::class, 'placementPricingSave'])->name('admin.setting.save.placement.pricing');
            Route::put('update/{id}', [SettingsController::class, 'placementPricingUpdate'])->name('admin.setting.update.placement.pricing');
            Route::delete('delete/{id}', [SettingsController::class, 'placementPricingDelete'])->name('admin.setting.delete.placement.pricing');
        });

        //Guide
        Route::prefix('guide')->group(function () {
            Route::post('save', [SettingsController::class, 'guideSave'])->name('admin.setting.save.guide');
        });

        //Promo Code
        Route::prefix('promo/code')->group(function () {
            Route::post('save', [SettingsController::class, 'promoCodeSave'])->name('admin.setting.save.promo.code');
            Route::put('update/{id}', [SettingsController::class, 'promoCodeUpdate'])->name('admin.setting.update.promo.code');
            Route::delete('delete/{id}', [SettingsController::class, 'promoCodeDelete'])->name('admin.setting.delete.promo.code');
        });
    });
    //Notifications
    Route::post('/onesignal/webhook', [OneSignalWebhookController::class, 'handleNotification']);
    
    // System Notifications
    Route::prefix('notifications')->group(function () {
        Route::post('/mark-as-read/{id}', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead'])->name('admin.notifications.mark-as-read');
        Route::post('/mark-all-as-read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead'])->name('admin.notifications.mark-all-as-read');
        Route::get('/get', [\App\Http\Controllers\Admin\NotificationController::class, 'getNotifications'])->name('admin.notifications.get');
        Route::get('/unread-count', [\App\Http\Controllers\Admin\NotificationController::class, 'getUnreadCount'])->name('admin.notifications.unread-count');
        Route::get('/all', [\App\Http\Controllers\Admin\NotificationController::class, 'allNotifications'])->name('admin.notifications.all');
    });

    // Test Notifications (for development/testing)
    Route::prefix('test')->group(function () {
        Route::post('/send-notification', [\App\Http\Controllers\Admin\TestNotificationController::class, 'sendTestNotification'])->name('admin.test.send-notification');
        Route::get('/admin-users', [\App\Http\Controllers\Admin\TestNotificationController::class, 'getAdminUsers'])->name('admin.test.admin-users');
    });
});
