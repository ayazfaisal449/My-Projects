<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_participants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('user_id');

            // RSVP/participation status for both public & private
            $table->enum('rsvp', ['pending', 'accepted', 'rejected', 'cancelled', 'checked_in'])->default('pending');
            $table->timestamp('applied_at')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->text('note')->nullable();
            $table->enum('request_type', ['public_join', 'private_invitation', 'team_invitation'])->default('public_join');
            $table->unsignedBigInteger('invited_by')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();
            $table->unique(['event_id', 'user_id'], 'ep_user_unique');
            
            $table->index(['event_id', 'rsvp']);
            $table->index(['user_id', 'rsvp']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_participants');
    }
};
