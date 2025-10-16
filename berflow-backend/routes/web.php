<?php

use App\Http\Controllers\GoogleCalendarController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\WebhookController;
use Illuminate\Support\Facades\Route;

define('file_upload_path', public_path('portal/assets/upload/'));

// redirect / to login
Route::get('/', function () {
})->middleware('check.user');

// super admin portal routes

require __DIR__ . '/admin.php';
require __DIR__ . '/owner.php';
require __DIR__ . '/pharmacy.php';
require __DIR__ . '/patient.php';
require __DIR__ . '/doctor.php';
require __DIR__ . '/hospital.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/lab.php';
require __DIR__ . '/nurse.php';

Route::prefix('subscription')->name('subscription.')->group(function () {
    Route::get('/success', [WebhookController::class, 'success'])->name('success');
    Route::get('/cancel', [WebhookController::class, 'cancel'])->name('cancel');
    Route::post('/webhook/stripe', [WebhookController::class, 'stripeWebhook'])->name('webhook.stripe');
    Route::post('/webhook/paypal', [WebhookController::class, 'paypalWebhook'])->name('webhook.paypal');
});

Route::middleware('auth')->group(function () {
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::get('/show', [NotificationController::class, 'show'])->name('show');
        Route::get('/stats', [NotificationController::class, 'stats'])->name('stats');
        Route::patch('/{id}/seen', [NotificationController::class, 'markAsSeen'])->name('mark-seen');
        Route::patch('/mark-all-seen', [NotificationController::class, 'markAllAsSeen'])->name('mark-all-seen');
        Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');

        Route::get('/paginated', [NotificationController::class, 'paginated'])->name('paginated');
        Route::get('/search', [NotificationController::class, 'search'])->name('search');
        Route::post('/clear-all', [NotificationController::class, 'markAllAsClear'])->name('clear-all');
    });
});

Route::prefix('google-calendar')->group(function () {
    Route::get('/auth', [GoogleCalendarController::class, 'auth'])
        ->middleware(['auth', 'verified'])
        ->name('google.calendar.auth');

    Route::get('/callback', [GoogleCalendarController::class, 'callback'])
        ->name('google.calendar.callback');
});

Route::get('/ai-model', [TestController::class, 'index'])->name('index');
