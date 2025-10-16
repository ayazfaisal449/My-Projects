<?php
// database/migrations/xxxx_xx_xx_create_stripe_transfers_table.php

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
        Schema::create('stripe_transfers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payment_id');
            $table->unsignedBigInteger('user_id');
            $table->string('stripe_transfer_id')->unique();
            $table->string('destination_account'); // Stripe Connect account ID
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('usd');
            $table->enum('status', ['pending', 'paid', 'failed', 'canceled'])->default('pending');
            $table->enum('transfer_type', ['advance', 'final'])->default('advance');
            $table->json('metadata')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamp('transferred_at')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('payment_id')->references('id')->on('payments')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Indexes
            $table->index(['user_id', 'status']);
            $table->index(['payment_id']);
            $table->index(['stripe_transfer_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stripe_transfers');
    }
};
