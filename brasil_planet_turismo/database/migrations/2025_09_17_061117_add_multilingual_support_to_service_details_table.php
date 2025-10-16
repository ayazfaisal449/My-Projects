<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('service_details', function (Blueprint $table) {
            // Remove the old description fields since they will be handled by translations
            $table->dropColumn(['short_description', 'detailed_description']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_details', function (Blueprint $table) {
            // Add back the old fields if rolling back
            $table->text('short_description')->nullable();
            $table->text('detailed_description')->nullable();
        });
    }
};