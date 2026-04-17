<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTableTicket extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('files', function($table) {
            $table->unsignedBigInteger('deleted_at')->nullable();
        });
        Schema::table('file_relations', function($table) {
            $table->unsignedBigInteger('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('files', function($table) {
            $table->dropColumn('deleted_at');
        });
        Schema::table('file_relations', function($table) {
            $table->dropColumn('deleted_at');
        });
    }
}