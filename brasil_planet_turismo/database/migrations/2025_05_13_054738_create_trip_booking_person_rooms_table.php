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
        Schema::create('trip_booking_person_rooms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_person_id')->nullable();
            $table->unsignedBigInteger('booking_room_type_id')->nullable();
            $table->unsignedBigInteger('booking_room_category_id')->nullable();
            $table->unsignedBigInteger('booking_hotel_id')->nullable();
            $table->unsignedBigInteger('booking_id')->nullable();
            $table->unsignedBigInteger('trip_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trip_booking_person_rooms');
    }
};
