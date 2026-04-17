<?php

use Illuminate\Database\Migrations\Migration;

class UpdaterOfReceiptCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        ini_set('memory_limit', '512M');
        \App\Models\Receipt\Receipt::chunkById(50, function ($items) {
            foreach ($items as $receipt) {
                $totalPrice = $receipt->getTotalPrice();
                if (round($receipt->total_cost, 2) != round($totalPrice, 2)) {
                        $receipt->items_count = $receipt->getItemsCount();
                        $receipt->items_quantity = $receipt->getItemsQuantity();
                        $receipt->received_items_quantity = $receipt->getReceivedItemsQuantity();
                        $receipt->items_quantity_total = $receipt->getItemsQuantityTotal();
                        echo $receipt->id . " = " . $receipt->total_cost . " :" . $receipt->getTotalPrice() . "\n";
                        $receipt->total_cost = $receipt->getTotalPrice();
                        $receipt->unsetEventDispatcher();
                        $receipt->save();
                }
            }
        });
        echo "fisnished\n";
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
