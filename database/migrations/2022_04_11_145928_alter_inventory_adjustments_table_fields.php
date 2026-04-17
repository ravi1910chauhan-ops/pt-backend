<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterInventoryAdjustmentsTableFields extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('inventory_adjustments', function($table) {
            $table->dropColumn('title');
        });

        Schema::table('inventory_adjustments', function($table) {
            $table->dropColumn('upc');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_adjustments', function($table) {
            $table->string('upc')->nullable();
            $table->string('title')->nullable();
        });
    }
}
