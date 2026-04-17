<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class ChangeSyncronizeTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('synchronize_tasks', function ($table) {
            $table->dropColumn('model_id');
        });

        Schema::table('synchronize_tasks', function ($table) {
            $table->dropColumn('task_id');
        });

        Schema::table('synchronize_logs', function ($table) {
            $table->unsignedBigInteger('synchronize_task_id')->nullable()->after('id');
            $table->foreign('synchronize_task_id')
                ->references('id')->on('synchronize_tasks')->cascadeOnUpdate()->cascadeOnDelete();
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
