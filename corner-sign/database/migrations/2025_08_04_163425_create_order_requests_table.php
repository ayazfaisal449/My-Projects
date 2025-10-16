<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_requests', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->nullable();
            $table->string('driver_id')->nullable();

            $table->enum('request_status', [
                'Pending',
                'Full Service',
                'Sign Pickup only',
                'Sign Dropoff only'
            ])->default('Full Service')->nullable();

            $table->enum('status', [
                'Pending',
                'Started',
                'Signs Picked Up From Agent',
                'Signs Placed For Open House',
                'Approved By Agent',
                'Signs Dropped Off To Agent',
                'Completed',
                'Cancelled'
            ])->default('Pending')->nullable();

            $table->integer('tip')->nullable();
            $table->integer('rating')->nullable();
            $table->string('comments')->nullable();
            $table->dateTime('accepted_at')->nullable();
            $table->enum('order_type', [
                'Sign Pickup only',
                'Sign Dropoff only',
            ])->nullable();
            $table->timestamps();
            $table->softDeletes();

        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_requests');
    }
};
