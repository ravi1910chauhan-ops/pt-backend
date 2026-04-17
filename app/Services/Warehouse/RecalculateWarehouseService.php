<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Warehouse;

use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use App\Models\Warehouse\Warehouse;
use Illuminate\Support\Facades\DB;

/**
 * Class RecalculateWarehouseService
 * @package App\Services\Warehouse
 */
class RecalculateWarehouseService
{
    /**
     * Warehouse total cost should take each item in the
     * particular warehouse and multiply its inventory in this warehouse on calculated_cost of the item
     */
    public function getTotalCost(Warehouse $warehouse): float
    {
        // TODO: Query is taken from \App\Models\Warehouse\Warehouse::prepareItemsQuery
        // Looks ugly - refactoring is needed -
        // maybe we need to store the inventory of the item on each warehouse separately
        $query = Item::selectRaw(DB::raw('items.id,items.sku,items.calculated_cost,
        (CAST(IFNULL((SELECT SUM(receipt_items.received_qty) FROM
        receipt_items
        JOIN receipts
        ON receipts.id = receipt_items.receipt_id WHERE receipt_items.item_id = items.id AND receipts.receipt_type = '
            . Receipt::RECEIPT_TYPE_RECEIVING . ' AND
        receipts.warehouse_id = ' . $warehouse->id . '),0)
        + IFNULL((SELECT SUM(quantity) FROM inventory_adjustments WHERE inventory_adjustments.item_id = items.id AND
        inventory_adjustments.warehouse_id = ' . $warehouse->id . '),0)
        - IFNULL((SELECT SUM(quantity) FROM invoice_items JOIN invoices ON invoices.id = invoice_items.invoice_id
        WHERE invoice_items.item_id = items.id
        AND invoices.warehouse_id = ' . $warehouse->id . '),0) as SIGNED)) as total_inventory'))->groupBy('items.id');
        $query->having('total_inventory', '!=', 0);

        $data = $query->get();

        $sum = (float)$data->sum(function ($t) {
            return $t->calculated_cost * $t->total_inventory;
        });

        return round($sum, 2);
    }


    /**
     * @return int
     */
    public function getTotalItems(Warehouse $warehouse): int
    {
        return (int)$warehouse->inventoryAdjustments()->sum('quantity') +
            (int)$warehouse->receipts()->where('receipt_type', Receipt::RECEIPT_TYPE_RECEIVING)
                ->join('receipt_items', 'receipts.id', 'receipt_id')
                ->sum(DB::raw('received_qty')) -
            (int)$warehouse->invoices()->join('invoice_items', 'invoices.id', 'invoice_id')
                ->sum('invoice_items.quantity');
    }

    public function updateTotalItemsAndTotalCost()
    {
        $warehouses = Warehouse::all();
        foreach ($warehouses as $warehouse) {
            $totalCost = $this->getTotalCost($warehouse);
            $totalItems = $this->getTotalItems($warehouse);

            $warehouse->update([
                'total_cost' => $totalCost,
                'total_items' => $totalItems,
            ]);
        }
    }
}
