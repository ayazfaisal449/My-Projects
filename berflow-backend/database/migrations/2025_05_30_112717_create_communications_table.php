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
        Schema::create('communications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sender_id')->nullable();
            $table->string('sender_type')->nullable(); // 'user', 'doctor', 'patient', etc.
            $table->unsignedBigInteger('receiver_id')->nullable();
            $table->string('receiver_type')->nullable();
            $table->unsignedBigInteger('conversation_id')->nullable(); // For grouping messages
            $table->unsignedBigInteger('parent_id')->nullable(); // For replies
            $table->enum('type', ['sms', 'email']);
            $table->enum('direction', ['sent', 'received'])->default('sent');
            $table->text('subject')->nullable();
            $table->longText('content')->nullable();
            $table->json('metadata')->nullable(); // For additional data like email headers
            $table->enum('status', ['draft', 'pending', 'sent', 'delivered', 'read', 'failed'])->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['sender_id', 'sender_type']);
            $table->index(['receiver_id', 'receiver_type']);
            $table->index('conversation_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('communications');
    }
};
