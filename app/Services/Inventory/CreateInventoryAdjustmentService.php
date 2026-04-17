<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Inventory;

use App\Models\Auth\User;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Item\Item;
use App\Services\Item\RecalculateItemService;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\DB;

/**
 * Class CreateInventoryAdjustmentService
 * @package App\Services\Inventory
 */
class CreateInventoryAdjustmentService
{
    /**
     * @param array $data
     * @param User|Authenticatable $user
     * @return InventoryAdjustment
     */
    public function create(array $data, User|Authenticatable $user): InventoryAdjustment
    {
        $item = Item::where('sku', $data['sku'])->first();

        try {
            DB::beginTransaction();

            $inventoryAdjustment = new InventoryAdjustment;
            $inventoryAdjustment->warehouse_id = $data['warehouseId'];
            $inventoryAdjustment->item_id = $item->id;
            // TODO: maybe check when is no item receipts and use item cost+commission instead of calculated_cost
            $inventoryAdjustment->cost = $item->calculated_cost;
            $inventoryAdjustment->quantity = $data['quantity'];
            // total_cost should go after setting cost and quantity
            $inventoryAdjustment->total_cost = $inventoryAdjustment->getTotalCost();
            $inventoryAdjustment->notes = $data['notes'];
            $inventoryAdjustment->created_by = $user->id;
            $inventoryAdjustment->save();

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
