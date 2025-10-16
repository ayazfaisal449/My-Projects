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
        Schema::create('patient_treatments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id')->nullable();
            $table->string('test_date')->nullable();
            $table->string('inr')->nullable();
            $table->string('dose')->comment('mg/da')->nullable();
            $table->string('suggested_dose')->comment('mg/da')->nullable();
            $table->string('omits')->comment('days')->nullable();
            $table->string('review')->comment('days')->nullable();
            $table->string('suggested_review')->comment('days')->nullable();
            $table->text('attachments')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_treatments');
    }
};
