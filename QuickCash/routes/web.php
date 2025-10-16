<?php

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StripeWebhookController;
use Illuminate\Support\Facades\Route;

define('file_upload_path', public_path('portal/assets/upload/'));
Route::get('/', function () {
})->middleware('check.user');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::post('/stripe/webhook', [StripeWebhookController::class, 'handleWebhook']);

// notification routes
Route::middleware('auth')->group(function () {
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/mark-as-read/{id}', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
        Route::delete('/clear-all', [NotificationController::class, 'clearAll'])->name('notifications.clearAll');
    });
});
require __DIR__ . '/auth.php';
require __DIR__ . '/client.php';
require __DIR__ . '/admin.php';
