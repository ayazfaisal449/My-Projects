<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For MySQL, alter enum via raw SQL
        DB::statement("ALTER TABLE pharmacy_affiliated_hospitals
            MODIFY COLUMN request_status ENUM('Approved', 'Pending', 'Rejected')
            NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to only 'Approved', 'Pending'
        DB::statement("ALTER TABLE pharmacy_affiliated_hospitals
            MODIFY COLUMN request_status ENUM('Approved', 'Pending')
            NULL");
    }
};
