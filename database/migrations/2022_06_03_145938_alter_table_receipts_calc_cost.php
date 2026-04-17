<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTableReceiptsCalcCost extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('items', function($table) {
            $table->decimal('commission', 30, 8)->nullable()->change();
        });

        Schema::table('receipts', function($table) {
            $table->boolean('skip_update_observer')->default(false);
        });

        Schema::table('receipt_items', function($table) {
            $table->decimal('cost', 30, 8)->nullable()->change();
            $table->decimal('commission', 30, 8)->nullable()->change();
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
            $table->decimal('commission', 30, 8)->nullable()->change();
        });

        Schema::table('receipts', function($table) {
            $table->dropColumn('skip_update_observer');
        });

        Schema::table('receipt_items', function($table) {
            $table->decimal('cost', 30, 8)->nullable()->change();
            $table->decimal('commission', 30, 8)->nullable()->change();
        });
    }
}
