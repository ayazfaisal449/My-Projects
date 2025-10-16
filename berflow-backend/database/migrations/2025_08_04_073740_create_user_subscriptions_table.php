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
        Schema::create('user_subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subscription_plan_id')->constrained()->onDelete('cascade');
            $table->foreignId('payment_method_id')->nullable()->constrained('payment_methods');

            // Subscription timeline
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('trial_ends_at')->nullable();

                                                         // Subscription status
            $table->string('status')->default('active'); // active, canceled, expired
            $table->string('payment_gateway');           // stripe, paypal
            $table->string('gateway_subscription_id')->nullable();

            // Hospital-based pricing fields
            $table->unsignedInteger('hospital_count')->default(1);
            $table->decimal('base_price_per_hospital', 10, 2);
            $table->decimal('calculated_price', 10, 2);

                                                // Billing cycle
            $table->string('billing_interval'); // month, year
            $table->dateTime('next_billing_at')->nullable();

            // Additional metadata
            $table->json('metadata')->nullable();

            $table->timestamps();

            // Indexes for performance
            $table->index(['user_id', 'status']);
            $table->index(['ends_at', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_subscriptions');
    }
};
