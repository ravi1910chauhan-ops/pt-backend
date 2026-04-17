<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterTableTrackingNumbers extends Migration
{
    /**
     * Run the migrations.
     *
     */
    public function up()
    {
        try {
            Schema::table('tracking_numbers', function ($table) {
                if (DB::getDriverName() !== 'sqlite') {
                    $table->dropForeign(['created_by']);
                }
                $table->renameColumn('created_by', 'buyer_id');
                if (DB::getDriverName() !== 'sqlite') {
                    $table->foreign('buyer_id')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
                }
            });

            Schema::table('tracking_numbers', function ($table) {
                $table->unsignedBigInteger('created_by')->nullable()->after('buyer_id');
                if (DB::getDriverName() !== 'sqlite') {
                    $table->foreign('created_by')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
                }
            });
        } catch (Exception $e) {

        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tracking_numbers', function($table) {
            if (DB::getDriverName() !== 'sqlite') {
                $table->dropForeign(['created_by']);
            }
            $table->dropColumn('created_by');
        });

        Schema::table('tracking_numbers', function($table) {
            if (DB::getDriverName() !== 'sqlite') {
                $table->dropForeign(['buyer_id']);
            }
            $table->renameColumn('buyer_id', 'created_by');
            if (DB::getDriverName() !== 'sqlite') {
                $table->foreign('created_by')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
            }
        });
    }
}
