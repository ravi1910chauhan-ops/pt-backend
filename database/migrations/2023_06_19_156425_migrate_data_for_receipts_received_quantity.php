<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Receipt\Receipt;

class MigrateDataForReceiptsReceivedQuantity extends Migration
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
        foreach ($query->lazy(1000) as $receipt) {
            $receipt->received_items_quantity = $receipt->getReceivedItemsQuantity();
            $receipt->items_quantity_total = $receipt->getItemsQuantityTotal();
            $receipt->unsetEventDispatcher();
            $receipt->update([
                'received_items_quantity' => $receipt->received_items_quantity,
                'items_quantity_total' => $receipt->items_quantity_total,
            ]);
            
            if ($i == 0) {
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
