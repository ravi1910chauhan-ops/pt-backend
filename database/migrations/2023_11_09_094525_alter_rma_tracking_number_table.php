<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterRmaTrackingNumberTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rma_tracking_numbers', function (Blueprint $table) {
            $table->dropUnique('rma_tracking_numbers_tracking_number_unique');
        });
        Schema::table('rma_tracking_numbers', function (Blueprint $table) {
            $table->unique(['return_task_id', 'tracking_number'], 'rma_tracking_numbers_tracking_number_unique');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('rma_tracking_numbers', function (Blueprint $table) {
            $table->dropUnique('rma_tracking_numbers_tracking_number_unique');
        });
        Schema::table('rma_tracking_numbers', function (Blueprint $table) {
            $table->unique('tracking_number', 'rma_tracking_numbers_tracking_number_unique');
        });
    }
}
