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
        Schema::table('case_template_selected', function (Blueprint $table) {
            $table->string('is_pdfgenerate')->after('client_reject_reason')->default(0)->comment('0:pending,1:generated');;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('case_template_selected', function (Blueprint $table) {
            $table->dropColumn('is_pdfgenerate');
        });
    }
};
