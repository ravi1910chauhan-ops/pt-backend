<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCreatedAtIndexesToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->index('created_at');
        });

        Schema::table('receipts', function (Blueprint $table) {
            $table->index('created_at');
        });

        Schema::table('tracking_numbers', function (Blueprint $table) {
            $table->index('created_at');
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->index('created_at');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->index('created_at');
        });

        Schema::table('credit_charges', function (Blueprint $table) {
            $table->index('created_at');
        });

        Schema::table('return_task_items', function (Blueprint $table) {
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
