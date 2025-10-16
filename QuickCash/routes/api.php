<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\Http\Controllers\Api\Client\BrokerController;
use App\Http\Controllers\Api\Client\ConversationController;
use App\Http\Controllers\Api\Client\DashboardController;
use App\Http\Controllers\Api\Client\DocumentController;
use App\Http\Controllers\Api\Client\InvoiceController;
use App\Http\Controllers\Api\Client\MessageController;
use App\Http\Controllers\Api\Client\MessageDocumentController;
use App\Http\Controllers\Api\Client\NotificationController;
use App\Http\Controllers\Api\Client\PaymentController;
use App\Http\Controllers\Api\Client\ProfileController;
use App\Http\Controllers\Api\Client\StripeController;
use App\Http\Resources\Auth\UserResource;
use Illuminate\Http\Request;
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

Route::prefix('auth')->group(function () {
    // Public endpoints
    Route::middleware('throttle:5,1')->group(function () {
        // Registration
        Route::post('/register', [AuthController::class, 'register'])
            ->name('api.auth.register');

        // Login
        Route::post('/login', [AuthController::class, 'login'])
            ->name('api.auth.login');
    });

    // Password reset endpoints
    Route::prefix('password')->group(function () {
        Route::post('/forgot', [ForgotPasswordController::class, 'sendResetCode'])
            ->middleware('throttle:3,1')
            ->name('api.auth.password.forgot');

        Route::post('/verify', [ForgotPasswordController::class, 'verifyResetCode'])
            ->name('api.auth.password.verify');

        Route::post('/reset', [ResetPasswordController::class, 'resetPassword'])
            ->name('api.auth.password.reset');
    });

    // Authenticated endpoints
    Route::middleware('auth:sanctum')->group(function () {
        // Logout
        Route::post('/logout', [AuthController::class, 'logout'])
            ->name('api.auth.logout');

        // Get authenticated user
        Route::get('/user', function (Request $request) {
            return new UserResource($request->user());
        })->name('api.auth.user');
    });
});

// Example protected API resource route
Route::middleware('auth:sanctum', 'check.user.status')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('api.client.dashboard');

    Route::get('invoices', [InvoiceController::class, 'getInvoices'])->name('api.client.invoices');
    Route::get('invoices/details', [InvoiceController::class, 'getInvoiceDetails'])->name('api.client.invoices.details');

    Route::post('invoices/create', [InvoiceController::class, 'createInvoice'])->name('api.client.invoices.create');
    Route::post('invoices/update', [InvoiceController::class, 'updateInvoice'])->name('api.client.invoices.update');
    Route::post('invoices/delete', [InvoiceController::class, 'deleteInvoice'])->name('api.client.invoices.delete');

    Route::get('invoices/documents/download', [InvoiceController::class, 'downloadInvoiceDocument'])->name('api.client.invoices.documents.download');
    Route::get('invoices/documents/download-all', [InvoiceController::class, 'downloadAllInvoiceDocuments'])->name('api.client.invoices.documents.download-all');

    Route::get('brokers', [BrokerController::class, 'getBrokers']);
    Route::post('brokers/create', [BrokerController::class, 'createBroker']);
    Route::get('brokers/details', [BrokerController::class, 'getBrokerDetails']);
    Route::post('brokers/update', [BrokerController::class, 'updateBroker']);
    Route::post('brokers/delete', [BrokerController::class, 'deleteBroker']);

    Route::get('payments', [PaymentController::class, 'getPayments']);
    Route::post('payments/details', [PaymentController::class, 'getPaymentDetails']);
    Route::post('payments/download', [PaymentController::class, 'downloadPayment']);

    Route::get('documents', [DocumentController::class, 'getDocuments']);

    Route::get('conversation', [ConversationController::class, 'getConversation']);

// Messages
    Route::post('conversation/messages', [MessageController::class, 'getMessages']);
    Route::post('conversation/messages/send', [MessageController::class, 'sendMessage']);

// Message Documents
    Route::get('messages/documents/download', [MessageDocumentController::class, 'download'])
        ->name('api.client.messages.documents.download');

    Route::post('messages/mark-read', [MessageController::class, 'markAsRead']);

    Route::get('profile', [ProfileController::class, 'getProfile'])->name('api.client.profile');
    Route::post('profile/update', [ProfileController::class, 'updateProfile'])->name('api.client.profile.update');
    Route::post('profile/change-password', [ProfileController::class, 'changePassword'])->name('api.client.profile.change-password');
    Route::post('profile/update-image', [ProfileController::class, 'updateProfileImage'])->name('api.client.profile.update-image');

    // Stripe Connect endpoints
    Route::prefix('stripe')->group(function () {
        Route::get('/connect', [StripeController::class, 'connectAccount']);
        Route::get('/callback', [StripeController::class, 'callback']);
        Route::get('/account-status', [StripeController::class, 'accountStatus']);
        Route::get('/login-link', [StripeController::class, 'createLoginLink']);
    });

    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);                          // GET /api/client/notifications
        Route::get('/unread-count', [NotificationController::class, 'unreadCount']);        // GET /api/client/notifications/unread-count
        Route::get('/recent', [NotificationController::class, 'recent']);                   // GET /api/client/notifications/recent
        Route::get('/{id}', [NotificationController::class, 'show']);                       // GET /api/client/notifications/{id}
        Route::post('/{id}/mark-as-read', [NotificationController::class, 'markAsRead']);   // POST /api/client/notifications/{id}/mark-as-read
        Route::post('/mark-all-as-read', [NotificationController::class, 'markAllAsRead']); // POST /api/client/notifications/mark-all-as-read
        Route::post('/{id}/delete', [NotificationController::class, 'destroy']);            // POST /api/client/notifications/{id}/delete
        Route::post('/clear-all', [NotificationController::class, 'clearAll']);             // POST /api/client/notifications/clear-all
    });

});
