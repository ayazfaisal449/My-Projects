<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_internal_event_participants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_internal_event_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('status', ['invited', 'accepted', 'rejected', 'maybe'])->default('invited');
            $table->text('response_note')->nullable();
            $table->timestamp('invited_at')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
            
            $table->unique(['team_internal_event_id', 'user_id'], 'tiep_user_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_internal_event_participants');
    }
};
