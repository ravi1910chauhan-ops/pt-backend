<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class RemoveFieldsReturnTaskTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('return_tasks', function($table) {
            $table->dropColumn('deleted_at');
        });
        Schema::table('return_task_items', function($table) {
            $table->dropColumn('deleted_at');
        });
        Schema::table('return_task_item_serials', function($table) {
            $table->dropColumn('deleted_at');
        });
        Schema::table('rma_tracking_numbers', function($table) {
            $table->dropColumn('deleted_at');
        });
        Schema::table('rma_tracking_number_items', function($table) {
            $table->dropColumn('deleted_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('return_tasks', function($table) {
            $table->unsignedBigInteger('deleted_at')->nullable();
        });
        Schema::table('return_task_items', function($table) {
            $table->unsignedBigInteger('deleted_at')->nullable();
        });
        Schema::table('return_task_item_serials', function($table) {
            $table->unsignedBigInteger('deleted_at')->nullable();
        });
        Schema::table('rma_tracking_numbers', function($table) {
            $table->unsignedBigInteger('deleted_at')->nullable();
        });
        Schema::table('rma_tracking_number_items', function($table) {
            $table->unsignedBigInteger('deleted_at')->nullable();
        });
    }
}
