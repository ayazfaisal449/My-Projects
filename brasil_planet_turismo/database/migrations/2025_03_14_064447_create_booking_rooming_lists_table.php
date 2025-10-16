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
        Schema::create('booking_rooming_lists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_detail_id')->nullable();
            $table->string('person')->nullable();
            $table->unsignedBigInteger('bed_for_persons')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_rooming_lists');
    }
};
