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
        Schema::create('communication_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('communication_id');
            $table->string('original_name');
            $table->string('storage_path');
            $table->string('mime_type');
            $table->unsignedInteger('size')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->foreign('communication_id')
                ->references('id')
                ->on('communications')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('communication_attachments');
    }
};
