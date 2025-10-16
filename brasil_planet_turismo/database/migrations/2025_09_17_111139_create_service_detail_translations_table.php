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
        Schema::create('service_detail_translations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_detail_id');
            $table->unsignedBigInteger('language_id');
            $table->text('short_description')->nullable(); // Translated short description
            $table->text('detailed_description')->nullable(); // Translated detailed description
            $table->timestamps();
            $table->foreign('service_detail_id')->references('id')->on('service_details')->onDelete('cascade');
            $table->foreign('language_id')->references('id')->on('languages')->onDelete('cascade');
            $table->unique(['service_detail_id', 'language_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_detail_translations');
    }
};