<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::dropIfExists('transactions');
    }

    public function down()
    {
        // Recreation logic would go here if you needed to rollback
        // But typically you wouldn't recreate in the down() for a drop migration
    }
};
