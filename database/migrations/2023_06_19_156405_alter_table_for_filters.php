<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTableForFilters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoices', function($table) {
            $table->boolean('filter_has_serials')->nullable();
        });
        Schema::table('receipts', function($table) {
            $table->boolean('filter_has_serials')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoices', function($table) {
            $table->dropColumn('filter_has_serials');
        });
        Schema::table('receipts', function($table) {
            $table->dropColumn('filter_has_serials');
        });
    }
}
