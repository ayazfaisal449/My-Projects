<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['event', 'team', 'individual'])->default('individual');
            $table->string('title')->nullable();
            
            // Polymorphic relationships
            $table->unsignedBigInteger('conversable_id')->nullable();
            $table->string('conversable_type')->nullable();
            
            $table->unsignedBigInteger('created_by');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index(['conversable_type', 'conversable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
