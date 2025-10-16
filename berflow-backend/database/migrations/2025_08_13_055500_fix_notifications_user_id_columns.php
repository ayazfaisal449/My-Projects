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
        Schema::table('notifications', function (Blueprint $table) {
            // Change to TEXT to store either single integers or JSON arrays
            $table->json('excluded_user_id')->nullable()->change();
            $table->json('specified_user_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->unsignedBigInteger('excluded_user_id')->nullable()->change();
            $table->unsignedBigInteger('specified_user_id')->nullable()->change();
        });
    }
};
