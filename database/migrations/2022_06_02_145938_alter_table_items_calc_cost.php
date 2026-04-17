<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTableItemsCalcCost extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('items', function($table) {
            $table->decimal('calculated_cost', 30, 8)->nullable()->change();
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
            $table->decimal('calculated_cost', 30, 8)->nullable()->change();
        });
    }
}
