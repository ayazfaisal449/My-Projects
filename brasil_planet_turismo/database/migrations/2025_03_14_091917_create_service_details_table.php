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
        Schema::create('service_details', function (Blueprint $table) {
            $table->id();
            $table->enum('status', ['Active', 'Deactivated'])->nullable();
            $table->unsignedBigInteger('vehicle_type_id')->nullable();
            $table->text('short_description')->nullable();
            $table->text('detailed_description')->nullable();
            $table->integer('max_capacity')->nullable();
            $table->text('service_agenda_id')->nullable();
            $table->unsignedBigInteger('added_by')->nullable();
            $table->unsignedBigInteger('service_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_details');
    }
};
