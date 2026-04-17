<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTableTrackingNumbers2 extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('tracking_numbers', function ($table) {
            $table->boolean('created_from_receipt')->nullable()->default(false)->after('delivered_date');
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
            $table->dropColumn('created_from_receipt');
        });
    }
}
