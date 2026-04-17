<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Invoice\Invoice;
use App\Models\Receipt\Receipt;

class MigrateDataForFilters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $query = Invoice::query();
        $i=0;
        
        foreach ($query->lazy(1000) as $invoice) {
            $invoice->filter_has_serials = false;
            $invoiceItems = $invoice->items;
            foreach ($invoiceItems as $invoiceItem) {
                if (is_countable($invoiceItem->item->serials) &&
                    count($invoiceItem->item->serials) > 0) {
                    foreach ($invoiceItem->item->serials as $serials) {
                        if ($serials->is_used) {
                            $invoice->filter_has_serials = true;
                            break 2;
                        }
                    }
                }
            }
            
            $invoice->unsetEventDispatcher();
            $invoice->update(['filter_has_serials', $invoice->filter_has_serials]);
            
            if ($i == 0) {
                flush();
            }
            $i++;
        }
        
        $query = Receipt::query();
        $i=0;
        foreach ($query->lazy(1000) as $receipt) {
            $receipt->filter_has_serials = false;
            $receiptItems = $receipt->items;
            foreach ($receiptItems as $receiptItem) {
                if (is_countable($receiptItem->item->serials) &&
                    count($receiptItem->item->serials) > 0) {
                    foreach ($receiptItem->item->serials as $serials) {
                        if ($serials->is_used) {
                            $receipt->filter_has_serials = true;
                            break 2;
                        }
                    }
                }
            }
            
            $receipt->unsetEventDispatcher();
            $receipt->update(['filter_has_serials', $receipt->filter_has_serials]);
            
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
