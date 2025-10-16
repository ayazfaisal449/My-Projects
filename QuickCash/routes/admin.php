<?php

use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\CommunicationController;
use App\Http\Controllers\Admin\ConnectionRequestController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReportingController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix'     => 'admin',
    'as'         => 'admin.',
    'middleware' => ['auth', 'role:admin'],
], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'view'])->name('view');
        Route::post('/update', [ProfileController::class, 'updateProfile'])->name('update');
        Route::post('/change/password', [ProfileController::class, 'profileChangePassword'])
            ->name('change.password');
        Route::post('/update/image', [ProfileController::class, 'profileImageUpdate'])
            ->name('update.image');

    });

    Route::prefix('connections-requests')->name('connections.requests.')->group(function () {
        Route::get('/', [ConnectionRequestController::class, 'index'])->name('index');
        Route::post('/{broker}/accept', [ConnectionRequestController::class, 'accept'])->name('accept');
        Route::post('/reject', [ConnectionRequestController::class, 'reject'])->name('reject');
    });

    Route::prefix('invoices')->name('invoices.')->group(function () {
        Route::get('/', [InvoiceController::class, 'index'])->name('index');
        Route::get('view/{invoice}', [InvoiceController::class, 'view'])->name('view');

        Route::get('{invoice}/download/{document}', [InvoiceController::class, 'downloadDocument'])
            ->name('download');

        Route::get('{invoice}/download-all', [InvoiceController::class, 'downloadAllDocuments'])
            ->name('download-all');

        Route::post('approve', [InvoiceController::class, 'approve'])->name('approve');
        Route::post('reject', [InvoiceController::class, 'reject'])->name('reject');
        Route::post('requested', [InvoiceController::class, 'requested'])->name('requested');

        Route::get('/{id}/details', [InvoiceController::class, 'details'])->name('details');

        Route::post('/process-payment', [InvoiceController::class, 'processPayment'])->name('process-payment');
    });

    Route::prefix('clients')->name('clients.')->group(function () {
        Route::get('/', [ClientController::class, 'index'])->name('index');
        Route::get('/view/{client}', [ClientController::class, 'view'])->name('view');

        Route::post('/change/status', [ClientController::class, 'changeStatus'])->name('change.status');

        Route::post('destroy/{client}', [ClientController::class, 'destroy'])
            ->name('destroy');
    });

    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/', [DocumentController::class, 'index'])->name('index');
        Route::get('/{document}/edit', [DocumentController::class, 'edit'])->name('edit');
        Route::get('/create', [DocumentController::class, 'create'])->name('create');
        Route::post('/store', [DocumentController::class, 'store'])->name('store');
        Route::put('/{document}', [DocumentController::class, 'update'])->name('update');
        Route::delete('/{document}', [DocumentController::class, 'destroy'])->name('destroy');

    });
    Route::prefix('communication')->name('communication.')->group(function () {
        Route::get('/', [CommunicationController::class, 'index'])->name('index');
        Route::get('/conversations', [CommunicationController::class, 'getConversations'])->name('conversations');
        Route::get('/conversation/{participantId}', [CommunicationController::class, 'getConversation'])->name('get.conversation');
        Route::get('/messages/{conversationId}', [CommunicationController::class, 'getMessages'])->name('messages');
        Route::post('/send-message', [CommunicationController::class, 'sendMessage'])->name('send.message');
        Route::post('/mark-read/{conversationId}', [CommunicationController::class, 'markAsRead'])->name('mark.read');
        Route::get('/search-clients', [CommunicationController::class, 'searchClients'])->name('search.clients');
    });

    Route::prefix('reporting')->name('reporting.')->group(function () {
        Route::get('/invoices', [ReportingController::class, 'invoices'])->name('invoices');
        Route::get('/clients', [ReportingController::class, 'clients'])->name('clients');
        Route::get('/payments', [ReportingController::class, 'payments'])->name('payments');
        Route::get('/export', [ReportingController::class, 'export'])
            ->name('export');

    });

    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])->name('index');
        Route::get('/view/{payment}', [PaymentController::class, 'view'])->name('view');
        Route::get('/download/{payment}', [PaymentController::class, 'download'])
            ->name('download');
        Route::post('/process-payment', [PaymentController::class, 'processPayment'])->name('process.payment');
        Route::get('/unpaid', [PaymentController::class, 'unpaidInvoices'])->name('unpaid');
        Route::get('/unpaid/view/{invoice}', [PaymentController::class, 'viewUnpaidInvoice'])->name('unpaid.view');
    });

});
