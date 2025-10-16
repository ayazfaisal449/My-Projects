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
        Schema::create('booking_user_infos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('booking_detail_id')->nullable();
            $table->enum('tour_operator', ['Yes', 'No'])->default('No')->nullable();
            $table->unsignedBigInteger('tour_operator_id')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('nationality')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_user_infos');
    }
};
