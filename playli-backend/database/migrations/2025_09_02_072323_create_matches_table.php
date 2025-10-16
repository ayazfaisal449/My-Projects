<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete(); // your team
            $table->foreignId('event_id')->nullable()->constrained()->nullOnDelete();

            // Opponent can be free-text or a team in the system
            $table->foreignId('opponent_team_id')->nullable()->constrained('teams')->nullOnDelete();
            $table->string('opponent_team_name')->nullable();

            $table->dateTime('match_date');
            $table->time('match_time')->nullable();
            $table->unsignedSmallInteger('team_score')->default(0);
            $table->unsignedSmallInteger('opponent_score')->default(0);
            $table->enum('result', ['pending', 'win', 'loss', 'draw'])->default('pending');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
