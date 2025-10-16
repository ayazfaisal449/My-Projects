<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('sport_type_id')->constrained()->cascadeOnDelete();

            // From your form
            $table->unsignedTinyInteger('age_min')->nullable();
            $table->unsignedTinyInteger('age_max')->nullable();
            $table->unsignedSmallInteger('total_users_required')->default(0);
            $table->enum('team_type', ['public', 'semi_public'])->default('public');
            $table->string('home')->nullable();
            $table->string('logo_path')->nullable();
            $table->text('description')->nullable();
            $table->json('upcoming_events')->nullable(); // Calendar events

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['active', 'archived'])->default('active');

            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
