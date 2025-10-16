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
        Schema::create('billing_invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id');
            $table->string('invoice_number')->unique();

            // Company Info
            $table->string('company_name')->nullable();
            $table->string('company_address')->nullable();
            $table->string('company_address1')->nullable();
            $table->string('company_tel')->nullable();
            $table->string('company_email')->nullable();

            // Client Snapshot Info
            $table->string('client_tel')->nullable();
            $table->string('client_address')->nullable();
            $table->string('client_email')->nullable();

            // Dates
            $table->date('date_of_issue')->nullable();
            $table->date('due_date')->nullable();

            // Totals
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('total_due', 10, 2)->default(0);
            $table->string('claim_type')->nullable()->comment('cms1500 or ub04');
            $table->unsignedBigInteger('claim_id')->nullable();
            $table->foreignId('user_id')->constrained();
            $table->string('status', 50)->default('pending');
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_invoices');
    }
};
