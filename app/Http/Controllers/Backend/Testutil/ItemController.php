<?php

namespace App\Http\Controllers\Backend\Testutil;

use App\Http\Controllers\Controller;
use App\Models\Item\Item;
use App\Services\Item\RecalculateItemService;

class ItemController extends Controller
{
    public function calculatedCost()
    {
        $item = Item::where('id', '2675')->first();

        // Move this block inside recalculateCalculatedCost when we are debugging calculations
        // https://w3tls.net/aq7NIG78cfabc21977f6c8b05be6f6399643e5.png
        //  Used to debug issues with calculated costs
//            $log = [
//                'calculatedCost' => $calculatedCost,
//                'inventory' => $newInventory,
//                'prevCalcCost' => $prevCalcCost, 
//                'receiptId' => $receiptItem->receipt_id,
//                'receiptDate' => $receiptItem->receipt->created_at->toDateTime(),
//                'inventoryAdjustmentInventory' => $inventoryAdjustmentInventory,
//                'receiptInventory' => $receiptItemInventory,
//                'invoiceInv' => $invoiceItemInventory,
//                'receivedQty' => $receivedQty
//            ];
//            echo "<pre>";
//            print_r($log);
//            echo "</pre>";


        $calculatedCost = (new RecalculateItemService())->recalculateCalculatedCost($item);
        echo $calculatedCost;
    }
}
