<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterItemsTableForSku extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('items', function($table) {
            $table->string('upc', 20)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
    }
}
