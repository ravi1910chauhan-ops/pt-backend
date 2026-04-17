<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTableForReceipts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('receipts', function($table) {
            $table->integer('items_quantity_total')->nullable()->after('items_quantity');
            $table->integer('received_items_quantity')->nullable()->after('items_quantity');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('receipts', function($table) {
            $table->dropColumn('items_quantity_total');
            $table->dropColumn('received_items_quantity');
        });
    }
}
