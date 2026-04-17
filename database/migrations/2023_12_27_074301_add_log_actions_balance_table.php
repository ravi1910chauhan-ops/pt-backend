<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddLogActionsBalanceTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!App::runningUnitTests()) { // wrap with runningUnitTests because sqllite doesnot copying table
            \DB::table('log_actions')->truncate(); // remove all data
            \DB::statement('CREATE TABLE log_actions_balances LIKE log_actions');
            \DB::statement('INSERT log_actions_balances SELECT * FROM log_actions');
        } else {
            Schema::create('log_actions_balances', function (Blueprint $table) {
                $table->id();
                $table->integer('user_id')->nullable();
                $table->decimal('balance_before', 15, 2)->nullable();
                $table->decimal('balance_after', 15, 2)->nullable();
                $table->unsignedBigInteger('created_at')->nullable();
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
