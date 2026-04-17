<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateSerialHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('serial_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('serial_id');
            $table->unsignedBigInteger('receipt_id')->nullable();
            $table->unsignedBigInteger('invoice_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('serial_id')->references('id')->on('serials')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('receipt_id')->references('id')->on('receipts')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('invoice_id')->references('id')->on('invoices')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreign('created_by')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->unsignedInteger('created_at')->nullable();
            $table->unsignedInteger('updated_at')->nullable();
        });

        Schema::table('serials', function($table) {
            if (DB::getDriverName() !== 'sqlite') {
                $table->dropForeign(['receipt_id']);
            }
            $table->dropColumn('receipt_id');
        });

        Schema::table('serials', function($table) {
            if (DB::getDriverName() !== 'sqlite') {
                $table->dropForeign(['invoice_id']);
            }
            $table->dropColumn('invoice_id');
        });

        Schema::table('serials', function($table) {
            if (DB::getDriverName() !== 'sqlite') {
                $table->dropForeign(['created_by']);
            }
            $table->dropColumn('created_by');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('serial_histories');
        Schema::table('serials', function($table) {
            $table->unsignedBigInteger('invoice_id')->nullable();
            if (DB::getDriverName() !== 'sqlite') {
                $table->foreign('invoice_id')->references('id')->on('invoices')->cascadeOnUpdate()->cascadeOnDelete();
            }
            $table->unsignedBigInteger('receipt_id')->nullable();
            if (DB::getDriverName() !== 'sqlite') {
                $table->foreign('receipt_id')->references('id')->on('receipts')->cascadeOnUpdate()->cascadeOnDelete();
            }
            $table->unsignedBigInteger('created_by')->nullable();
            if (DB::getDriverName() !== 'sqlite') {
                $table->foreign('created_by')->references('id')->on('users')->cascadeOnUpdate()->cascadeOnDelete();
            }
        });
    }
}
