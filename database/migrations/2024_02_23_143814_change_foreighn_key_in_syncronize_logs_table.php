<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeForeighnKeyInSyncronizeLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (DB::getDriverName() !== 'sqlite') {
            Schema::table('synchronize_logs', function (Blueprint $table) {
                $table->dropForeign('synchronize_logs_synchronize_task_id_foreign');
            });

            Schema::table('synchronize_logs', function (Blueprint $table) {
                $table->foreign('synchronize_task_id')
                    ->references('id')
                    ->on('synchronize_tasks')->cascadeOnUpdate()->cascadeOnDelete();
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
        Schema::table('syncronize_logs', function (Blueprint $table) {
            //
        });
    }
}
