<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterTableFiles extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        Schema::table('files', function($table) {
            $table->string('url_modified')->after('url')->nullable();
            $table->decimal('file_size_modified', 30, 8)->after('file_size')->nullable();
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
            $table->dropColumn('url_modified');
        });
        Schema::table('files', function($table) {
            $table->dropColumn('file_size_modified');
        });
    }
}