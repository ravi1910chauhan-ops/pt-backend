<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterReceiptItemsTableForSorting extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('receipt_items', function($table) {
            $table->double('total_cost')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('receipt_items', function($table) {
            $table->dropColumn('total_cost');
        });
    }
}
