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
        Schema::create('applicant_trackings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('job_post_id');
            $table->string('name');
            $table->string('experience');
            $table->string('job_title');
            $table->string('photo')->nullable(true);
            $table->string('email');
            $table->string('resume');
            $table->string('resume_name');
            $table->dateTime('schedule_interview')->nullable(true);
            $table->enum('status', ['applied', 'shortlisted', 'first_interview', 'second_interview','offering','hired','rejected'])->default('applied');
            $table->foreign('job_post_id')->references('id')->on('job_posts')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_trackings');
    }
};
