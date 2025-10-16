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
        Schema::create('placement_pricings', function (Blueprint $table) {
            $table->id();
            $table->string('no_of_signs_start')->nullable();
            $table->string('no_of_signs_end')->nullable();
            $table->string('total_cost')->nullable();
            $table->string('drivers_pay')->comment('Full Service')->nullable();
            $table->unsignedBigInteger('added_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('placement_pricings');
    }
};
