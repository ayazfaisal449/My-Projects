<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('gavel_document_trackings', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('gavel_document_id');
            $table->bigInteger('action_user_id');
            $table->enum('stage_status', ['legal_action', 'document_drafted','sent_for_approval','approved','completed']);
            $table->enum('client_action', ['approved', 'reject'])->nullable();
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gavel_document_trackings');
    }
};
