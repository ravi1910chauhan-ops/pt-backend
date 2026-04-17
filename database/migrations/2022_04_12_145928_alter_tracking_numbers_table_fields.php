<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTrackingNumbersTableFields extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('tracking_numbers', function($table) {
            $table->unsignedBigInteger('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tracking_numbers', function($table) {
            $table->dropColumn('deleted_at');
        });
    }
}
