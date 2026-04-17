<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeLogActionTableStructure extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_actions', function (Blueprint $table) {
            $table->dropColumn('entity_diff');
        });

        Schema::table('log_actions', function (Blueprint $table) {
            $table->dropColumn('entity_before_request');
        });

        Schema::table('log_actions', function (Blueprint $table) {
            $table->decimal('event_user_balance_before', 15, 2)->change();
            $table->decimal('event_user_balance_after', 15, 2)->change();
        });

        Schema::table('log_actions', function (Blueprint $table) {
            $table->dropColumn('updated_at');
        });

        // Step 1: Add a new datetime column
        Schema::table('log_actions', function (Blueprint $table) {
            $table->timestamp('created_at_new')->nullable(true);
        });

        // Step 2: Update the new datetime column with converted values
        if (!App::runningUnitTests()) { // wrap with runningUnitTests because sqllite doesnot support FROM_UNIXTIME
            DB::table('log_actions')
                ->update(['created_at_new' => DB::raw('FROM_UNIXTIME(created_at)')]);
        }

        // Step 3: Drop the old created_at column
        Schema::table('log_actions', function (Blueprint $table) {
            $table->dropColumn('created_at');
        });

        // Step 4: Rename the new column to created_at
        Schema::table('log_actions', function (Blueprint $table) {
            $table->renameColumn('created_at_new', 'created_at');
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
