<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTransactionRewardsTableAddField extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('transaction_rewards', function($table) {
            $table->unsignedBigInteger('tracking_id')->nullable();
            $table->foreign('tracking_id')->references('id')->on('tracking_numbers')->cascadeOnUpdate()->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('transaction_rewards', function($table) {
            $table->dropColumn('tracking_id');
        });
    }
}
