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
        Schema::create('booking_hotels', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedBigInteger('hotel_id')->nullable();
            $table->date('check_in_date')->nullable();
            $table->date('check_out_date')->nullable();
            $table->integer('extra_charges')->nullable();
            $table->integer('special_discount')->nullable();
            $table->text('extra_charges_comments')->nullable();
            $table->text('special_discount_comments')->nullable();
            $table->enum('status', ['Not Confirmed', 'Waiting for Confirmation of Change', 'Confirmed by Email', 'Confirmed - Added to Allotment'])
                  ->default('Not Confirmed')
                  ->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_hotels');
    }
};
