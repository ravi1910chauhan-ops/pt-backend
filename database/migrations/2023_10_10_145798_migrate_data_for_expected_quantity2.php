<?php

use App\Models\Receipt\Receipt;
use Illuminate\Database\Migrations\Migration;

class MigrateDataForExpectedQuantity2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $query = Receipt::query();
        $i=0;
        foreach ($query->lazy(100) as $receipt) {
            $receipt->items_expected_qty = $receipt->getExpectedItemsQuantity();
            $receipt->items_received_qty = $receipt->getReceivedItemsQuantity();
            $receipt->total_cost = $receipt->getTotalPrice();
            $receipt->unsetEventDispatcher();
            $receipt->update([
                'items_received_quantity' => $receipt->items_received_qty,
                'items_expected_qty' => $receipt->items_expected_qty,
                'total_cost' => $receipt->total_cost,
            ]);

            if ($i > 100) {
                $i = 0;
                flush();
            }
            $i++;
        }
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
