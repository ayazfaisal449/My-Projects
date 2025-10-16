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
        Schema::table('orders', function (Blueprint $table) {
            // Agent requested sign count (total signs requested by agent)
            $table->integer('agent_requested_sign_count')->nullable()->after('no_of_signs');
            
            // Additional sign count (extra signs beyond base limit)
            $table->integer('additional_sign_count')->default(0)->after('agent_requested_sign_count');
            
            // Additional cost for extra signs ($10 per additional sign)
            $table->decimal('additional_cost', 10, 2)->default(0.00)->after('additional_sign_count');
            
            // Total calculated price (base price + additional cost)
            $table->decimal('total_calculated_price', 10, 2)->nullable()->after('additional_cost');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'agent_requested_sign_count',
                'additional_sign_count', 
                'additional_cost',
                'total_calculated_price'
            ]);
        });
    }
};
