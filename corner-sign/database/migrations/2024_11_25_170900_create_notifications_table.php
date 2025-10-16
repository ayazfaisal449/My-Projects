<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // Simple integer column
            $table->string('onesignal_id')->nullable();
            $table->text('message');
            $table->json('data')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('opened_at')->nullable();
            $table->timestamps();

            // Indexes (optional but recommended)
            $table->index('user_id');
            $table->index('onesignal_id');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
