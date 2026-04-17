<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterSerialHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('serial_histories', function (Blueprint $table) {
            if (DB::getDriverName() !== 'sqlite') {
                $table->dropForeign(['created_by']);
            }
            $table->dropColumn('created_by');
        });

        Schema::table('serials', function($table) {
            $table->unsignedBigInteger('created_by')->nullable();
            if (DB::getDriverName() !== 'sqlite') {
                $table->foreign('created_by')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('serials', function($table) {
            if (DB::getDriverName() !== 'sqlite') {
                $table->dropForeign(['created_by']);
            }
            $table->dropColumn('created_by');
        });

        Schema::table('serial_histories', function (Blueprint $table) {
            $table->unsignedBigInteger('created_by')->nullable();
            if (DB::getDriverName() !== 'sqlite') {
                $table->foreign('created_by')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
            }
        });
    }
}
