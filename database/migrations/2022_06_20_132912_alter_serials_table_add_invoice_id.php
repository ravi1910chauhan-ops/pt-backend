<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AlterSerialsTableAddInvoiceId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('serials', function($table) {
            $table->unsignedBigInteger('invoice_id')->nullable()->after('receipt_id');
            $table->foreign('invoice_id')->references('id')->on('invoices')->cascadeOnUpdate()->cascadeOnDelete();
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
                $table->dropForeign(['invoice_id']);
            }
        });
    }
}
