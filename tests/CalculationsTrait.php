<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace Tests;

use App\Models\Auth\User;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Invoice\Invoice;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Receipt\ReceiptItem;
use App\Services\Balance\UserBalanceService;
use App\Services\Item\RecalculateItemService;
use App\Services\Warehouse\RecalculateWarehouseService;

trait CalculationsTrait
{
    /**
     * This function can be used as helper after arranging test data
     * in order not to recalculate it by yourself
     * and test arranged data to be more consistent in cases where it is needed
     * especially when test check the calculations
     * NOTE: it can cause test to execute longer because of additional queries
     * so use this method when you only need to test something that specific to calculations
     */
    public function initCalculations(): void
    {
        $inventories = InventoryAdjustment::query()->get();
        $invoices = Invoice::query()->get();
        $items = Item::query()->get();
        $receipts = Receipt::query()->get();
        $receiptItems = ReceiptItem::query()->get();
        $users = User::query()->get();

        foreach ($inventories as $inventoryAdjustment) {
            /** @var InventoryAdjustment $inventoryAdjustment */
            $inventoryAdjustment->total_cost = $inventoryAdjustment->getTotalCost();
            $inventoryAdjustment->save();
        }

        foreach ($invoices as $invoice) {
            /** @var Invoice $invoice */
            $invoice->items_count = $invoice->getItemsCount();
            $invoice->items_quantity = $invoice->getItemsQuantity();
            $invoice->total_cost = $invoice->getTotalPrice();
            $invoice->save();
        }

        foreach ($receiptItems as $receiptItem) {
            /** @var ReceiptItem $receiptItem */
            $receiptItem->total_cost = $receiptItem->getTotalPrice();
            $receiptItem->save();
        }

        foreach ($receipts as $receipt) {
            /** @var Receipt $receipt */
            $receipt->items_count = $receipt->getItemsCount();
            $receipt->items_received_qty = $receipt->getReceivedItemsQuantity();
            $receipt->total_cost = $receipt->getTotalPrice();
            $receipt->save();
        }

        foreach ($items as $item) {
            (new RecalculateItemService())->updateCalculatedFields($item);
        }

        // recalculate all warehouses
        (new RecalculateWarehouseService())->updateTotalItemsAndTotalCost();

        foreach ($users as $user) {
            // recalculate payments and historical balances
            (new UserBalanceService())->recalculateBalance($user);
        }
    }
}
