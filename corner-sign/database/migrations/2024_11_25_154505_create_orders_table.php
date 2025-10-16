<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->nullable();

            $table->text('open_house_address')->nullable();
            $table->string('open_house_address_lat_long')->nullable();
            $table->string('open_house_address_date')->nullable();
            $table->string('open_house_address_time')->nullable();
            $table->string('open_house_address_sign_placement_time')->nullable();

            $table->text('signs_pick_up_address_from_agent')->nullable();
            $table->string('signs_pick_up_address_from_agent_lat_long')->nullable();
            $table->string('signs_pick_up_address_from_agent_date')->nullable();
            $table->string('signs_pick_up_address_from_agent_time')->nullable();

            $table->text('signs_drop_off_address_to_agent')->nullable();
            $table->string('signs_drop_off_address_to_agent_lat_long')->nullable();
            $table->string('signs_drop_off_address_to_agent_date')->nullable();
            $table->string('signs_drop_off_address_to_agent_time')->nullable();
            $table->enum('signs_drop_off_address_to_agent_same_as_pick_up_address', ['Yes', 'No'])->default('No')->nullable();

            $table->unsignedBigInteger('placement_pricing_id')->nullable();
            $table->string('no_of_signs')->nullable();
            $table->string('charges')->nullable();
            $table->string('original_amount')->nullable();
            $table->unsignedBigInteger('promo_code_id')->nullable();
            $table->string('promo_code_amount')->nullable();
            $table->text('signs_location')->nullable();

            $table->text('attachments')->nullable();
            $table->text('instructions')->nullable();
            $table->enum('request_status', [
                'Pending',
                'Full Service',
                'Sign Pickup only',
                'Sign Dropoff only'
            ])->default('Pending')->nullable();

            $table->enum('status', [
                'Pending',
                'Started',
                'Signs Picked Up From Agent',
                'Signs Placed For Open House',
                'Approved By Agent',
                'Signs Dropped Off To Agent',
                'Completed',
                'Cancelled'
            ])->default('Pending')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->unsignedBigInteger('added_by')->nullable();
            $table->text('sign_placed')->nullable();
            $table->text('sign_dropoff')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
