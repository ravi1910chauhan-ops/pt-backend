<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterReceiptsTableFieldSyncId extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {        
        Schema::table('receipts', function($table) {
            $table->string('sync_id')->nullable();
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
            $table->dropColumn('sync_id');
        });
    }
}
