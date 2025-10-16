<?php

use App\Http\Controllers\Client\BrokerController;
use App\Http\Controllers\Client\CommunicationController;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\DocumentController;
use App\Http\Controllers\Client\InvoiceController;
use App\Http\Controllers\Client\PaymentController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\Client\ReportingController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix'     => 'client',
    'as'         => 'client.',
    'middleware' => ['auth', 'role:client', 'check.user'],
], function () {
    // Client dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::get('/dashboard/payment-chart-data', [DashboardController::class, 'getPaymentChartData'])
        ->name('dashboard.payment.chart.data');

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'view'])->name('view');
        Route::post('/update', [ProfileController::class, 'updateProfile'])->name('update');
        Route::post('/change/password', [ProfileController::class, 'profileChangePassword'])
            ->name('change.password');
        Route::post('/update/image', [ProfileController::class, 'profileImageUpdate'])
            ->name('update.image');

        Route::get('/payment/setup', [ProfileController::class, 'showPaymentSetup'])
            ->name('payment.setup');

        Route::get('/payment/connect', [ProfileController::class, 'connectStripeAccount'])
            ->name('payment.connect');

        Route::get('/payment/callback', [ProfileController::class, 'stripeCallback'])
            ->name('payment.callback');

    });

    Route::resource('brokers', BrokerController::class);

    Route::prefix('invoices')->name('invoices.')->middleware(['auth', 'check.stripe.account'])->group(function () {
        Route::get('/', [InvoiceController::class, 'index'])->name('index');
        Route::get('create', [InvoiceController::class, 'create'])
            ->name('create');

        Route::get('review/{invoice}', [InvoiceController::class, 'review'])
            ->name('review');

        Route::post('store', [InvoiceController::class, 'store'])
            ->name('store');

        Route::get('edit/{invoice}', [InvoiceController::class, 'edit'])
            ->name('edit');

        Route::post('update/{invoice}', [InvoiceController::class, 'update'])
            ->name('update');

        Route::post('delete/{invoice}', [InvoiceController::class, 'delete'])
            ->name('delete');

        Route::get('{invoice}/download/{document}', [InvoiceController::class, 'downloadDocument'])
            ->name('download');
        Route::get('{invoice}/download-all', [InvoiceController::class, 'downloadAllDocuments'])
            ->name('download-all');
    });

    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])->name('index');
        Route::get('/view/{payment}', [PaymentController::class, 'view'])->name('view');
        Route::get('/download/{payment}', [PaymentController::class, 'download'])
            ->name('download');
    });
    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/', [DocumentController::class, 'index'])->name('index');
        Route::get('/view/{documentId}', [DocumentController::class, 'showDocument'])
            ->name('view');
        Route::get('/download/{document}', [DocumentController::class, 'download'])
            ->name('download');
    });
    Route::prefix('reporting')->name('reporting.')->group(function () {
        Route::get('/', [ReportingController::class, 'index'])
            ->name('index');
        Route::get('/invoices', [ReportingController::class, 'getInvoices'])->name('invoices');
        Route::get('/payments', [ReportingController::class, 'getPayments'])->name('payments');

        Route::post('/invoices/export', [ReportingController::class, 'exportInvoices'])
            ->name('invoices.export');

        Route::post('/reporting/payments/export', [ReportingController::class, 'exportPayments'])
            ->name('payments.export');
    });
    Route::prefix('communication')->name('communication.')->group(function () {

        Route::post('start-conversation', [CommunicationController::class, 'startConversationWithAdmin'])
            ->name('start.with.admin');
        Route::get('/', [CommunicationController::class, 'index'])->name('index');
        Route::get('/conversations', [CommunicationController::class, 'getUserConversations'])->name('conversations');
        Route::get('/conversation/{participantId}', [CommunicationController::class, 'getConversation'])->name('conversation');
        Route::get('/messages/{conversationId}', [CommunicationController::class, 'getMessages'])->name('messages');
        Route::post('/send-message', [CommunicationController::class, 'sendMessage'])->name('send.message');
        Route::post('/mark-read/{conversationId}', [CommunicationController::class, 'markAsRead'])->name('mark.read');

        Route::get('/check-admin-conversation', [CommunicationController::class, 'checkAdminConversation'])
            ->name('check.admin.conversation');
    });

});
