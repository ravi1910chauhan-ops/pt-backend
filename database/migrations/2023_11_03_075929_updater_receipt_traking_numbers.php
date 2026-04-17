<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class UpdaterReceiptTrakingNumbers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $trackingNumbers = DB::table('tracking_numbers')
            ->join('receipts', 'tracking_numbers.receipt_id', '=', 'receipts.id')
            ->select(
                'tracking_numbers.id',
                'created_from_receipt',
                'tracking_number',
                'receipts.buyer_id as receiptBuyerId',
                'tracking_numbers.buyer_id as buyerId'
            )
            ->whereRaw('receipts.buyer_id <> tracking_numbers.buyer_id AND created_from_receipt=1')
            ->get();

        foreach ($trackingNumbers as $trackingNumber) {
            DB::Table('tracking_numbers')
                ->where('id', $trackingNumber->id)
                ->update(['buyer_id' =>  $trackingNumber->receiptBuyerId]);
        }

        $trackingNumbers2 = DB::table('tracking_numbers')
            ->join('receipts', 'tracking_numbers.receipt_id', '=', 'receipts.id')
            ->select(
                'tracking_numbers.id',
                'created_from_receipt',
                'errors',
                'tracking_number',
            )
            ->whereRaw('receipts.buyer_id = tracking_numbers.buyer_id AND created_from_receipt=0 AND errors=1')
            ->get();

        foreach ($trackingNumbers2 as $trackingNumber) {
            DB::Table('tracking_numbers')
                ->where('id', $trackingNumber->id)
                ->update(['errors' =>  0]);
        }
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
