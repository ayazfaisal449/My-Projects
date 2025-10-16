<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_ratings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('event_id');
            $table->unsignedBigInteger('rater_id');
            $table->unsignedBigInteger('rated_user_id');
            
            $table->unsignedTinyInteger('rating')->comment('1-5 star rating');
            $table->text('feedback')->nullable();
            $table->enum('rating_type', ['event_organizer', 'event_participant', 'team_member'])->default('event_participant');
            $table->boolean('is_anonymous')->default(false);
            $table->boolean('is_verified_participant')->default(false);
            
            $table->timestamps();
            
            $table->unique(['event_id', 'rater_id', 'rated_user_id']);
            $table->index(['rated_user_id', 'rating']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_ratings');
    }
};
