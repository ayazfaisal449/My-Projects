<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('billing_manual_claim_ub04_line_items', function (Blueprint $table) {
            $table->engine = 'InnoDB ROW_FORMAT=DYNAMIC';
            $table->id();

            // Foreign key to the main claim table
            $table->foreignId('claim_id')->constrained('billing_manual_claim_ub04')->onDelete('cascade');

                                                                       // Line item fields (FL 42-49)
            $table->string('rev_code', 10)->nullable();                // Revenue code (FL 42)
            $table->string('description', 255)->nullable();            // Description
            $table->string('hcpcs_code', 20)->nullable();              // HCPCS code (FL 44)
            $table->date('service_date')->nullable();                  // Service date (FL 45)
            $table->decimal('service_units', 10, 2)->nullable();       // Service units (FL 46)
            $table->decimal('total_charges', 12, 2)->default(0);       // Total charges (FL 47)
            $table->decimal('non_covered_charges', 12, 2)->default(0); // Non-covered charges (FL 48)

                                                        // Optional fields
            $table->integer('line_number')->nullable(); // Line number (1, 2, 3...)
            $table->string('modifier', 10)->nullable(); // Modifier if needed

            $table->timestamps();

            // Index for better performance
            $table->index('claim_id');
        });
    }

    public function down()
    {
        Schema::dropIfExists('billing_manual_claim_ub04_line_items');
    }
};
