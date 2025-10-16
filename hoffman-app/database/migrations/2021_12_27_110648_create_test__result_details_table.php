<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTestResultDetailsTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('test__result_details', function (Blueprint $table) {
			$table->id();
			$table->integer('question_id');
			$table->longText('answer_given');
			$table->integer('answer')->nullable();
			$table->integer('check')->nullable();
			$table->integer('status')->default(1);
			$table->integer('test_result_id');
			$table->integer('user_id');
			$table->softDeletes();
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
		Schema::dropIfExists('test__result_details');
	}
}
