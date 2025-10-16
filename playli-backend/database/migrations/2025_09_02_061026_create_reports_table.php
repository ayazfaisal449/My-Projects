<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reporter_id');
            
            // Polymorphic relationships for what is being reported
            $table->unsignedBigInteger('reportable_id');
            $table->string('reportable_type'); // Event, Team, User, etc.
            
            $table->enum('reason', ['inappropriate_content', 'spam', 'harassment', 'fake_event', 'other'])->default('other');
            $table->text('description');
            $table->json('evidence')->nullable(); // Screenshots, links, etc.
            $table->enum('status', ['pending', 'investigating', 'resolved', 'dismissed'])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->unsignedBigInteger('resolved_by')->nullable();
            $table->timestamp('resolved_at')->nullable();
            
            $table->timestamps();
            
            $table->index(['reportable_type', 'reportable_id']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
