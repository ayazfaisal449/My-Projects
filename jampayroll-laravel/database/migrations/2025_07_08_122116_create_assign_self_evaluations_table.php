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
        Schema::create('assign_self_evaluations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assign_evaluation_id');
            $table->unsignedBigInteger('user_id');
            $table->dateTime('due_date')->nullable();
            $table->enum('status',['pending','completed'])->default('pending');
            $table->timestamps();
            $table->foreign('assign_evaluation_id')->references('id')->on('assign_evaluations')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assign_self_evaluations');
    }
};
