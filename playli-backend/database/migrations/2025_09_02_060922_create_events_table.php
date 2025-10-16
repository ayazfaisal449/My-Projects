<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('sport_type_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organizer_id')->constrained('users')->cascadeOnDelete();

            $table->enum('visibility', ['public', 'private'])->default('public');
            $table->text('description')->nullable();
            $table->string('location')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('zipcode')->nullable();
            $table->string('age_range')->nullable();
            $table->string('gender')->nullable();
            $table->unsignedBigInteger('team_id')->nullable();
            $table->boolean('member_invitation')->default(false);
            $table->string('timezone')->nullable();

            $table->dateTime('starts_at');
            $table->dateTime('ends_at')->nullable();
            $table->time('event_time')->nullable();
            $table->unsignedSmallInteger('max_participants')->nullable();

            $table->enum('status', ['draft', 'published', 'cancelled', 'completed'])->default('published');
            $table->boolean('requires_approval')->default(false);

            // Pricing if ever needed; 0 = free
            $table->decimal('price', 10, 2)->default(0);
            $table->string('currency', 3)->default('USD');

            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
