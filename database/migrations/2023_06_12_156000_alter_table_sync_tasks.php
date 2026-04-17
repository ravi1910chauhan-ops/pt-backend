<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTableSyncTasks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('synchronize_tasks', function($table) {
            $table->integer('task_id')->nullable()->after('task_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('synchronize_tasks', function($table) {
            $table->dropColumn('task_id');
        });
    }
}
