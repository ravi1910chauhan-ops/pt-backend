<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class AlterImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('images', function ($table) {
            $table->string('url_modified')->after('url')->nullable();
            $table->decimal('file_size', 30, 8)->nullable();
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
        Schema::table('images', function($table) {
            $table->dropColumn('url_modified');
        });
        Schema::table('images', function($table) {
            $table->dropColumn('file_size');
        });
        Schema::table('images', function($table) {
            $table->dropColumn('file_size_modified');
        });
    }
}
