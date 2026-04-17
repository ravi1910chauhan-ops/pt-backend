<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LogActionsBalanceTableAddLogActionId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_actions_balances', function (Blueprint $table) {
            $table->unsignedBigInteger('log_action_id')->after('balance_after')->nullable();
        });

        \DB::statement('UPDATE `log_actions_balances` SET `log_action_id` = `id`');

        Schema::table('log_actions_balances', function (Blueprint $table) {
            $table->foreign('log_action_id')->references('id')->on('log_actions')
                ->cascadeOnUpdate()->nullOnDelete();
        });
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
