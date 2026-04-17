<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class LogActionsBalanceTableDropColumns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!App::runningUnitTests()) { // wrap with runningUnitTests because sqllite doesnot copying table
            Schema::table('log_actions_balances', function (Blueprint $table) {
                $table->dropColumn('request_method');
            });

            Schema::table('log_actions_balances', function (Blueprint $table) {
                $table->dropColumn('request_url');
            });

            Schema::table('log_actions_balances', function (Blueprint $table) {
                $table->dropColumn('request_body');
            });

            Schema::table('log_actions_balances', function (Blueprint $table) {
                $table->dropColumn('event_entity_type');
            });

            Schema::table('log_actions_balances', function (Blueprint $table) {
                $table->dropColumn('event_entity_id');
            });

            Schema::table('log_actions_balances', function (Blueprint $table) {
                $table->dropColumn('request_user_id');
            });

            Schema::table('log_actions_balances', function (Blueprint $table) {
                $table->renameColumn('event_user_balance_after', 'balance_after');
            });

            Schema::table('log_actions_balances', function (Blueprint $table) {
                $table->renameColumn('event_user_balance_before', 'balance_before');
            });

            Schema::table('log_actions_balances', function (Blueprint $table) {
                $table->renameColumn('event_user_id', 'user_id');
            });

            Schema::table('log_actions_balances', function (Blueprint $table) {
                $table->dropColumn('entity_after_request');
            });

            Schema::table('log_actions_balances', function (Blueprint $table) {
                $table->dropColumn('event_triggered');
            });

            Schema::table('log_actions', function (Blueprint $table) {
                $table->dropColumn('event_user_balance_before');
            });

            Schema::table('log_actions', function (Blueprint $table) {
                $table->dropColumn('event_user_balance_after');
            });
        }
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
