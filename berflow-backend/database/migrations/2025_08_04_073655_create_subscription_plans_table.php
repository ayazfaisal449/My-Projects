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
        Schema::create('subscription_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('stripe_price_id')->nullable();
            $table->string('paypal_plan_id')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->string('interval'); // month, year
            $table->integer('interval_count')->default(1);
            $table->integer('trial_days')->default(0);
            $table->boolean('is_active')->default(true);
            $table->json('features')->nullable();
            $table->string('plan_type')->default('all');          // all, doctor, owner, pharmacy, hospital
            $table->integer('max_doctors')->nullable();           // Max doctors allowed
            $table->integer('max_pharmacies')->nullable();        // Max pharmacies allowed
            $table->integer('max_labs')->nullable();              // Max labs allowed
            $table->integer('max_users')->nullable();             // Max users from settings
            $table->integer('max_hospitals')->nullable();         // Max hospitals for owners
            $table->integer('max_hospital_requests')->nullable(); // Max hospital requests for pharmacies
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscription_plans');
    }
};
