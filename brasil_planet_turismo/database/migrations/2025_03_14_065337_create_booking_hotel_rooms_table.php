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
        Schema::create('booking_hotel_rooms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_detail_id')->nullable();
            $table->unsignedBigInteger('booking_hotel_id')->nullable();
            $table->string('hotel_name')->nullable();
            $table->unsignedBigInteger('room_category_id')->nullable();
            $table->string('check_in_date')->nullable();
            $table->string('check_out_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_hotel_rooms');
    }
};
