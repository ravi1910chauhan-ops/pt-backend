<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTableItems extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('items', function($table) {
            $table->double('calculated_cost')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('items', function($table) {
            $table->dropColumn('calculated_cost');
        });
    }
}
