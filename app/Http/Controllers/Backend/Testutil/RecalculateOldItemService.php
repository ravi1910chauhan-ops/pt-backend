<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Controllers\Backend\Testutil;

use App\Exceptions\GeneralException;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use DivisionByZeroError;
use Illuminate\Support\Facades\DB;

/**
 * Class RecalculateItemService
 * @package App\Services\Item
 */
class RecalculateOldItemService
{
    public function recalculateCalculatedCost(Item $item): float|null
    {
        $receipts = Receipt::query()
            ->whereHas('items', function ($q) use ($item) {
                $q->where('receipt_items.item_id', $item->id);
            })
            ->orderBy('created_at')
            ->get();

        $prevCalcCost = $item->cost + $item->commission;

        foreach ($receipts as $receipt) {
            $prevCalcCost = $this->recalculateReceipt($receipt, $item->id, $prevCalcCost);
        }
        return round($prevCalcCost, 2);
    }


    /**
     * @param Receipt $receipt
     * @param int $itemId
     * @param float|null $prevCalcCost
     * @return float|null
     */
    public function recalculateReceipt(Receipt $receipt, int $itemId, ?float $prevCalcCost = null): float|null
    {
        try {
            if ($receipt->receipt_type == Receipt::RECEIPT_TYPE_RECEIVING) {
                /** @var ReceiptItem $item */
                $item = $receipt->items()->where('item_id', $itemId)->first();
                if ($item) {
                    /** @var Item $itemModel */
                    $itemModel = $item->item;
                    $receivedQty = $item->receivied_qty ?? $item->quantity;


                    $invAdjInv = (int)$itemModel->inventoryAdjustments()
                        ->where('inventory_adjustments.created_at', '<', $receipt->created_at->timestamp)
                        ->sum('quantity');

                    $recInv = (int)$itemModel->receipts()
                        ->join('receipts', 'receipt_items.receipt_id', 'receipts.id')
                        ->where('receipts.created_at', '<', $receipt->created_at->timestamp)
                        ->where('receipts.receipt_type', Receipt::RECEIPT_TYPE_RECEIVING)
                        ->sum(DB::raw('receipt_items.received_qty'));

                    $invoiceInv = (int)$itemModel->invoices()
                        ->join('invoices', 'invoice_items.invoice_id', 'invoices.id')
                        ->where('invoices.created_at', '<', $receipt->created_at->timestamp)
                        ->sum('quantity');

                    $inventory = $invAdjInv + $recInv - $invoiceInv;
                    try {
                        $calculatedCost = (
                                ($prevCalcCost * ((double)$inventory))
                                + ((double)$receivedQty * ((double)$item->cost + (double)$item->commission))
                            ) / (double)($inventory + $receivedQty);
                    } catch (DivisionByZeroError $e) {
                        $calculatedCost = (
                            ($prevCalcCost * ((double)$inventory))
                            + ((double)$receivedQty * ((double)$item->cost + (double)$item->commission))
                        );
                    }
//
                    $log = [
                        'calculatedCost' => $calculatedCost,
                        'prevCalcCost' => $prevCalcCost,
                        'receiptId' => $receipt->id,
                        'receiptDate' => $receipt->created_at->timestamp,
                        'inventoryAdjustmentInventory' => $invAdjInv,
                        'receiptInventory' => $recInv,
                        'invoiceInv' => $invoiceInv,
                        'receivedQty' => $receivedQty
                    ];

                    echo "<pre>";
                    print_r($log);
                    echo "</pre>";

                    $prevCalcCost = $calculatedCost;
                }
            }
        } catch (GeneralException $ex) {
            //Do Nothing
        }

        return $prevCalcCost;
    }
}
