<?php

use Illuminate\Database\Migrations\Migration;

class LogActionsBalanceRemoveWhereUserNull extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \DB::statement('DELETE FROM `log_actions_balances` WHERE `user_id` IS NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
