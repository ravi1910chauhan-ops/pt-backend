<?php

use App\Models\Receipt\Receipt;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class MigrateDataForQuantity2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('receipt_items')
            ->join('receipts', 'receipt_items.receipt_id', '=', 'receipts.id')
            ->where('receipts.receipt_type', Receipt::RECEIPT_TYPE_ORDER)
            ->update([
                'receipt_items.expected_qty' => DB::raw('receipt_items.quantity'),
                'receipt_items.received_qty' => 0,
            ]);

        DB::table('receipt_items')
            ->join('receipts', 'receipt_items.receipt_id', '=', 'receipts.id')
            ->where('receipts.receipt_type', Receipt::RECEIPT_TYPE_RECEIVING)
            ->where('receipts.wpo', 0)
            ->update([
                'receipt_items.expected_qty' => 0,
                'receipt_items.received_qty' => DB::raw('receipt_items.quantity'),
            ]);

        DB::table('receipt_items')
            ->join('receipts', 'receipt_items.receipt_id', '=', 'receipts.id')
            ->where('receipts.receipt_type', Receipt::RECEIPT_TYPE_RECEIVING)
            ->where('receipts.wpo', 1)
            ->update([
                'receipt_items.expected_qty' => DB::raw('receipt_items.quantity'),
            ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}
