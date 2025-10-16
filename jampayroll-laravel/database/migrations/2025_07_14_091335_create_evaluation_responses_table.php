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
        Schema::create('evaluation_responses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('assign_self_evaluation_id')->nullable();
            $table->unsignedBigInteger('assign_for_evaluation_id')->nullable();
            $table->unsignedBigInteger('assign_evaluation_id');
            $table->unsignedBigInteger('user_id');
            $table->json('response');
            $table->integer('score')->nullable();
            $table->foreign('assign_evaluation_id')->references('id')->on('assign_evaluations')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('assign_self_evaluation_id')->references('id')->on('assign_self_evaluations')->onDelete('cascade');
            $table->foreign('assign_for_evaluation_id')->references('id')->on('assign_for_evaluations')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluation_responses');
    }
};
