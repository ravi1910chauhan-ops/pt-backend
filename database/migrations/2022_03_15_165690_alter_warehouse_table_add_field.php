<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterWarehouseTableAddField extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {        
        Schema::table('warehouses', function($table) {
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
        Schema::table('warehouses', function($table) {
            $table->dropColumn('sync_id');
        });
    }
}
