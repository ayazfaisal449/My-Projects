<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_method_id')->nullable()->constrained()->nullOnDelete();

            $table->string('type', 40); // signup_fee | boost_subscription
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->enum('status', ['pending', 'succeeded', 'failed', 'refunded', 'cancelled'])->default('pending');

                                                    // Gateways
            $table->string('provider')->nullable(); // paypal|stripe|...
            $table->string('provider_payment_id')->nullable();
            $table->json('provider_payload')->nullable();

            // Optional links for reporting
            $table->foreignId('boost_plan_id')->nullable()->constrained()->nullOnDelete();

            $table->timestamp('paid_at')->nullable();
            $table->text('failure_reason')->nullable();
            $table->json('metadata')->nullable(); // Additional payment data
            
            $table->timestamps();

            $table->index('type');
            $table->index(['status', 'type']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
