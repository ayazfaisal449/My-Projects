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
        Schema::create('booking_hotel_room_persons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_hotel_room_id');
            $table->unsignedBigInteger('person_id');
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('booking_hotel_room_id')->references('id')->on('booking_hotel_rooms')->onDelete('cascade');
            $table->foreign('person_id')->references('id')->on('booking_persons')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_hotel_room_persons');
    }
};
