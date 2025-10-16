<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_id');
            $table->unsignedBigInteger('user_id');

            $table->enum('role_in_team', ['owner', 'manager', 'member'])->default('member');
            $table->enum('status', ['pending', 'accepted', 'rejected', 'removed'])->default('pending');

            $table->unsignedBigInteger('invited_by')->nullable();
            $table->timestamp('invited_at')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamp('joined_at')->nullable();
            $table->text('invitation_message')->nullable();
            $table->text('rejection_reason')->nullable();

            $table->timestamps();
            $table->unique(['team_id', 'user_id'], 'tm_team_user_unique');
            
            $table->index(['team_id', 'status']);
            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};
