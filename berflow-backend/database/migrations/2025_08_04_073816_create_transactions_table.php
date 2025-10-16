<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subscription_id')->nullable()->constrained('user_subscriptions');
            $table->morphs('payable');

            // Payment amounts
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('USD');
            $table->decimal('tax_amount', 12, 2)->default(0);

            // Hospital pricing snapshot
            $table->unsignedInteger('hospital_count')->nullable();
            $table->decimal('price_per_hospital', 10, 2)->nullable();

            // Payment method details
            $table->string('payment_method_id')->nullable();
            $table->string('gateway_transaction_id')->nullable();
            $table->string('gateway_response')->nullable();

                                      // Transaction status
            $table->string('status'); // pending, completed, failed, refunded
            $table->string('type');   // subscription, appointment, etc.

            // Dates
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('refunded_at')->nullable();

            // Additional info
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
            $table->string('invoice_number')->nullable();

            $table->timestamps();

            // Indexes for performance
            $table->index(['user_id', 'status']);
            $table->index(['subscription_id', 'paid_at']);
            $table->index('gateway_transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
