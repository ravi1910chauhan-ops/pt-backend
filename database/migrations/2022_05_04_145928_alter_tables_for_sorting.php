<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTablesForSorting extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('receipts', function($table) {
            $table->integer('items_count')->nullable();
            $table->integer('items_quantity')->nullable();
            $table->double('total_cost')->nullable();
        });

        Schema::table('invoices', function($table) {
            $table->integer('items_count')->nullable();
            $table->integer('items_quantity')->nullable();
            $table->double('total_cost')->nullable();
        });

        Schema::table('items', function($table) {
            $table->integer('inventory')->nullable();
        });

        Schema::table('inventory_adjustments', function($table) {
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
        Schema::table('receipts', function($table) {
            $table->dropColumn('items_count');
        });

        Schema::table('receipts', function($table) {
            $table->dropColumn('items_quantity');
        });

        Schema::table('receipts', function($table) {
            $table->dropColumn('total_cost');
        });

        Schema::table('invoices', function($table) {
            $table->dropColumn('items_count');
        });

        Schema::table('invoices', function($table) {
            $table->dropColumn('items_quantity');
        });

        Schema::table('invoices', function($table) {
            $table->dropColumn('total_cost');
        });

        Schema::table('items', function($table) {
            $table->dropColumn('inventory');
        });

        Schema::table('inventory_adjustments', function($table) {
            $table->dropColumn('total_cost');
        });
    }
}
