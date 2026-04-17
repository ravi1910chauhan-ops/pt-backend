<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterHealthNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('notifications_healthcheck', function($table) {
            $table->tinyInteger('off_is_sent')->default(false);
            $table->tinyInteger('on_is_sent')->default(false);
        });
        Schema::table('notifications_healthcheck', function($table) {
            $table->dropColumn('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('notifications_healthcheck', function($table) {
            $table->tinyInteger('status')->nullable();
        });
        Schema::table('notifications_healthcheck', function($table) {
            $table->dropColumn(['off_is_sent', 'on_is_sent']);
        });
    }
}
