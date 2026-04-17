<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTableReceiptsForQty extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('receipts', function($table) {
            $table->boolean('wpo')->nullable()->default(false);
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
            $table->dropColumn('wpo');
        });
    }
}
