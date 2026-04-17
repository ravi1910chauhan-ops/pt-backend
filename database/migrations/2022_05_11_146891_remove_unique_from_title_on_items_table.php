<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class RemoveUniqueFromTitleOnItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('items', function ($table) {
            $table->dropUnique(['title']);
        });
    }

    public function down()
    {
        Schema::table('items', function ($table) {
            $table->unique(['title']);
        });
    }
}
