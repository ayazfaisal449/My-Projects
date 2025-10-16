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
        Schema::create('evaluation_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('evaluation_section_id');
            $table->unsignedBigInteger('scale_id')->nullable();

            $table->text('question_text');
            $table->string('slug');
            $table->enum('answer_type', ['input', 'checkbox', 'radio']);
            $table->integer('order')->default(0);
            
            $table->foreign('evaluation_section_id')->references('id')->on('evaluation_sections')->onDelete('cascade');
            $table->foreign('scale_id')->references('id')->on('scales')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluation_questions');
    }
};
