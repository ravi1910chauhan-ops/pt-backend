<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Item;

use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Class RecalculateItemService
 * @package App\Services\Item
 */
class RecalculateItemService
{
    public function updateCalculatedFields(Item $item): Item
    {
        // Important: only when there are no receipts we calculate Cost as cost+comission
        // if there are receipts calculatedCost will be calculated by cron job
        if ($item->receipts()->count() == 0) {
            $item->calculated_cost = $this->initialCalculatedCost($item);
            $item->calculated_cost_at = Carbon::now()->timestamp;
        }

        $item->inventory = $this->inventoryValue($item);
        $item->total_cost = $this->getTotalCost($item);

        $item->save();
        return $item;
    }

    /**
     * Total quantity of item among all warehouses
     */
    public function inventoryValue(Item $item): int
    {
        $inventoryAdjustmentQuantity = (int)$item->inventoryAdjustments()->sum('quantity');

        $receiptsQuantity = (int)$item->receipts()
            ->join('receipts', 'receipt_items.receipt_id', 'receipts.id')
            ->where('receipts.receipt_type', Receipt::RECEIPT_TYPE_RECEIVING)
            ->sum(DB::raw('received_qty'));

        $invoicesQuantity = (int)$item->invoices()->sum('quantity');

        return $inventoryAdjustmentQuantity + $receiptsQuantity - $invoicesQuantity;
    }

    /**
     * Total cost of items among all warehouses. As inventory * calculated_cost
     */
    public function getTotalCost(Item $item): float
    {
        return round((double)($item->inventory * (double)$item->calculated_cost), 2);
    }

    public function updateCalculatedCost(Item $item): Item
    {
        $item->calculated_cost = $this->recalculateCalculatedCost($item);
        $item->calculated_cost_at = Carbon::now()->timestamp;
        $item->total_cost = $this->getTotalCost($item);
        // turn off timestamp update because otherwise all items are marked as updated and therefore all items
        // will be send to synchronise to sellercloud. Can be removed after changing syncro logic on sellercloud
        $item->timestamps = false;
        $item->save();
        $item->timestamps = true; // otherwise created_at and updated_at are not Carbon instances

        return $item;
    }

    /**
     * Initial calculated cost. Is used when there no receipts with this item yet or
     * for the initialisation of the $calculatedCost for the first operation in the recalculateCalculatedCost
     */
    public function initialCalculatedCost(Item $item): float
    {
        $calculatedCost = $item->cost + $item->commission;
        return  round($calculatedCost, 2);
    }

    /**
     * Calculates calculatedCost of the item
     */
    public function recalculateCalculatedCost(Item $item): float
    {
        // get all receiptsItems, invoicesItem, and inventoryAdjustments for this item
        $receiptItems = $item->receipts()
            ->select(DB::raw('receipt_items.*, receipts.created_at as receipt_created_at'))
            ->join('receipts', 'receipt_items.receipt_id', 'receipts.id')
            ->where('receipts.receipt_type', Receipt::RECEIPT_TYPE_RECEIVING)
            ->orderBy('receipt_created_at', 'asc')
            ->get();

        $invoiceItems = $item->invoices()
            ->select(DB::raw('invoice_items.*, invoices.created_at as invoice_created_at'))
            ->join('invoices', 'invoice_items.invoice_id', 'invoices.id')
            ->orderBy('invoice_created_at', 'asc')
            ->get();

        $inventoryAdjustments = $item->inventoryAdjustments()->get();

        $calculatedCost = $this->initialCalculatedCost($item);
        $receiptItemInventory = 0;

        // according to the formula see: https://teamjiragbk.atlassian.net/wiki/spaces/BT/pages/3421798451/BMI+Formulas
        // we should iterate thought each receipt for this item
        // and try to understand what inventory of the item was before the moment of creating current receipt
        foreach ($receiptItems as $receiptItem) {
            $receiptCreatedAt = $receiptItem->receipt_created_at;

            // sum inventoryAdjustmentInventory
            $filteredAdjustments = $inventoryAdjustments->filter(function ($adjustment) use ($receiptCreatedAt) {
                return $adjustment->created_at->timestamp < $receiptCreatedAt;
            });
            $inventoryAdjustmentInventory = $filteredAdjustments->sum('quantity');

            // sum invoiceItemInventory
            $invoiceItemInventory = 0;
            foreach ($invoiceItems as $invoiceItem) {
                if ((int)$invoiceItem->invoice_created_at < (int)$receiptCreatedAt) {
                    $invoiceItemInventory = $invoiceItemInventory + $invoiceItem->quantity;
                } else {
                    break;
                }
            }

            $inventory = $inventoryAdjustmentInventory + $receiptItemInventory - $invoiceItemInventory;
            $receivedQty = $receiptItem->received_qty;
            $newInventory = (double)($inventory + $receivedQty);
            // change $receiptItemInventory to use it
            // as a previous sum  of receiptItemInventory the on the next iteration of the loop
            $receiptItemInventory = $receiptItemInventory + $receivedQty;


            $prevCalcCost = $calculatedCost;

            // if existing inventory or new inventory is negative - use previous value of calculatedCost
            if ($inventory < 0 || $newInventory <= 0) {
                $calculatedCost = $prevCalcCost;
            } else {
                $sum = (
                    ($calculatedCost * ((double)$inventory))
                    + ((double)$receivedQty * ((double)$receiptItem->cost + (double)$receiptItem->commission))
                );
                $calculatedCost = $sum / $newInventory;
            }
        }

        return round($calculatedCost, 2);
    }
}
