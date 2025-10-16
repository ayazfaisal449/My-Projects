<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestionBanksTable extends Migration
{
	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('question_banks', function (Blueprint $table) {
			$table->id();
			$table->longText('question');
			$table->longText('answer');
			$table->longText('option2');
			$table->longText('option3');
			$table->longText('option4');
			$table->longText('reference')->nullable();
			$table->integer('department_id');
			$table->integer('status')->default('1'); //1=active
			$table->string('created_by');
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
		Schema::dropIfExists('question_banks');
	}
}
