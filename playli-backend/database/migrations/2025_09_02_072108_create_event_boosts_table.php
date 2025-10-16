<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_boosts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('user_id'); // who applied the boost
            $table->unsignedBigInteger('boost_plan_id');

            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->enum('status', ['active', 'expired', 'cancelled'])->default('active');
            $table->unsignedInteger('boost_priority')->default(0); // Higher number = higher priority
            $table->json('boost_metadata')->nullable(); // Additional boost data
            
            $table->timestamps();
            
            $table->index(['status', 'boost_priority', 'ends_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_boosts');
    }
};
