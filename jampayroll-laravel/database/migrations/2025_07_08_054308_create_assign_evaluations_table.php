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
        Schema::create('assign_evaluations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('evaluation_template_id');

            $table->string('evaluation_type')->nullable();
            $table->enum('schedule',['daily','weekly','monthly','yearly','weekdays','custom'])->default('weekly');
            $table->integer('repeat_every')->nullable(true);
            $table->enum('time_unit',['days','weeks','months','years'])->nullable(true);

            $table->foreign('company_id')->references('id')->on('companies')->onDelete('cascade');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('evaluation_template_id')->references('id')->on('evaluation_templates')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assign_evaluations');
    }
};
