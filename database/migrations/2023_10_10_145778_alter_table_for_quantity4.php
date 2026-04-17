<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTableForQuantity4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('receipts', function($table) {
            $table->dropColumn('items_quantity_total');
        });
        Schema::table('receipts', function($table) {
            $table->dropColumn('received_items_quantity');
        });
        Schema::table('receipts', function($table) {
            $table->renameColumn('items_quantity', 'items_received_qty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //items_quantity
        //received_items_quantity
        //items_quantity_total 
        Schema::table('receipts', function($table) {
            $table->integer('items_quantity_total')->nullable()->after('items_quantity');
            $table->integer('received_items_quantity')->nullable()->after('items_quantity');
        });
        Schema::table('receipts', function($table) {
            $table->renameColumn('items_received_qty', 'items_quantity');
        });
    }
}
