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
        Schema::create('booking_basic_infos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_detail_id')->nullable();
            $table->string('trip_name')->nullable();
            $table->string('number_of_person')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_basic_infos');
    }
};
