<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterPaymentsTableFieldEndDate extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('payments', function($table) {
            $table->dropColumn('end_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payments', function($table) {
            $table->integer('end_date')->nullable();
        });
    }
}
