<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTableForLogActions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('log_actions', function($table) {
            $table->mediumText('entity_before_request')->change();
        });
        Schema::table('log_actions', function($table) {
            $table->mediumText('entity_after_request')->change();
        });
        Schema::table('log_actions', function($table) {
            $table->mediumText('entity_diff')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('log_actions', function($table) {
            $table->text('entity_before_request')->change();
        });
        Schema::table('log_actions', function($table) {
            $table->text('entity_after_request')->change();
        });
        Schema::table('log_actions', function($table) {
            $table->text('entity_diff')->change();
        });
    }
}
