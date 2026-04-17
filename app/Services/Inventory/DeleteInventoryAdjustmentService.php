<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Inventory;

use App\Models\Inventory\InventoryAdjustment;
use App\Services\Item\RecalculateItemService;
use Illuminate\Support\Facades\DB;

/**
 * Class DeleteInventoryAdjustmentService
 * @package App\Services\Inventory
 */
class DeleteInventoryAdjustmentService
{
    /**
     * @param InventoryAdjustment $inventoryAdjustment
     */
    public function delete(InventoryAdjustment $inventoryAdjustment): InventoryAdjustment
    {
        $item = $inventoryAdjustment->item;
        try {
            DB::beginTransaction();

            $inventoryAdjustment->delete();

            // update item inventory and total_cost
            (new RecalculateItemService())->updateCalculatedFields($item);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return $inventoryAdjustment;
    }
}
