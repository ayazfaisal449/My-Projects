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
        Schema::create('document_managers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('file_type')->nullable();
            $table->string('file')->nullable();
            $table->string('document_type')->nullable()->comment('1:for Supporting Documents, 2:for Deliverables,3:signed Document,4:drafted document');
            $table->integer('added_by')->nullable();
            $table->integer('client_id')->nullable();
            $table->integer('case_id')->nullable();
            $table->integer('selected_temp_id')->nullable()->comment('fk of case_template_selected table');
            $table->integer('gavel_document_id')->nullable()->comment('fk of gavel_documents table');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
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
        Schema::dropIfExists('document_managers');
    }
};
