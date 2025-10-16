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
        Schema::create('booking_user_info_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_detail_id')->nullable();
            $table->unsignedBigInteger('booking_user_info_id')->nullable();
            $table->string('name')->nullable();
            $table->string('dob')->nullable();
            $table->string('passport_no')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_user_info_details');
    }
};
