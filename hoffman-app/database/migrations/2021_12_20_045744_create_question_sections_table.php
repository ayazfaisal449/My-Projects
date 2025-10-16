    <?php
    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    class CreateQuestionSectionsTable extends Migration
    {
    	/**
    	 * Run the migrations.
    	 *
    	 * @return void
    	 */
    	public function up()
    	{
    		Schema::create('question_sections', function (Blueprint $table) {
    			$table->id();
    			$table->integer('question_id');
    			$table->integer('section_id');
    			$table->integer('department_id');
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
    		Schema::dropIfExists('question_sections');
    	}
    }

