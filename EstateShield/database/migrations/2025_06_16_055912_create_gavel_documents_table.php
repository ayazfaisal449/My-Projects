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
        Schema::create('gavel_documents', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->unsignedBigInteger('client_id');
            $table->unsignedBigInteger('case_id');
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->text('url');
            $table->string('format');
            $table->enum('current_stage_status', ['legal_action', 'document_drafted','sent_for_approval','approved','completed'])->default('legal_action');
            $table->enum('client_action', ['approved', 'reject'])->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('gavel_documents');
    }
};
