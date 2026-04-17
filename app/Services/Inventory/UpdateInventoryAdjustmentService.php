<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Inventory;

use App\Models\Inventory\InventoryAdjustment;
use App\Services\Item\RecalculateItemService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

/**
 * Class UpdateInventoryAdjustmentService
 * @package App\Services\Inventory
 */
class UpdateInventoryAdjustmentService
{
    /**
     * @param InventoryAdjustment $inventoryAdjustment
     * @param array $data
     * @return InventoryAdjustment
     */
    public function update(InventoryAdjustment $inventoryAdjustment, array $data): InventoryAdjustment
    {
        try {
            DB::beginTransaction();

            $inventoryAdjustment->warehouse_id = Arr::get($data, 'warehouseId');
            $inventoryAdjustment->quantity = Arr::get($data, 'quantity');
            $inventoryAdjustment->notes = Arr::get($data, 'notes');
            $inventoryAdjustment->total_cost = $inventoryAdjustment->getTotalCost();
            $inventoryAdjustment->save();

            // update item inventory and total_cost
            (new RecalculateItemService())->updateCalculatedFields($inventoryAdjustment->item);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return $inventoryAdjustment;
    }
}
