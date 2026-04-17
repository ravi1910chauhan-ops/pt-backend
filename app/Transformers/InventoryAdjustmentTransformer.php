<?php

namespace App\Transformers;

use App\Models\Inventory\InventoryAdjustment;
use League\Fractal\Resource\Item;
use League\Fractal\TransformerAbstract;

/**
 * Class InventoryAdjustmentTransformer
 *
 * @package App\Transformers
 */
class InventoryAdjustmentTransformer extends TransformerAbstract
{
    /** @var array */
    protected $availableIncludes = ['warehouse', 'item', 'user'];

    /**
     * List of resources to automatically include
     *
     * @var array
     */
    protected $defaultIncludes = [];

    /**
     * @param InventoryAdjustment $inventoryAdjustment
     *
     * @return array
     */
    public function transform(InventoryAdjustment $inventoryAdjustment): array
    {
        return [
            'id'    => $inventoryAdjustment->id,
            'itemImage' => null,
            'title'  => $inventoryAdjustment->title,
            'upc'  => $inventoryAdjustment->upc,
            'cost'  => $inventoryAdjustment->cost,
            'quantity'  => $inventoryAdjustment->quantity,
            'totalCost'  => $inventoryAdjustment->getTotalCost(),
            'notes'  => $inventoryAdjustment->notes,
            'created_at'  => $inventoryAdjustment->created_at->timestamp,
            'updated_at'  => $inventoryAdjustment->updated_at->timestamp,
        ];
    }

    /**
     * @param InventoryAdjustment $inventoryAdjustment
     * @return Item|null
     */
    public function includeWarehouse(InventoryAdjustment $inventoryAdjustment): ?Item
    {
        if (!$inventoryAdjustment->warehouse) {
            return null;
        }
        return $this->item($inventoryAdjustment->warehouse, new InventoryAdjustmentTransformer());
    }

    /**
     * @param InventoryAdjustment $inventoryAdjustment
     * @return Item|null
     */
    public function includeItem(InventoryAdjustment $inventoryAdjustment): ?Item
    {
        if (!$inventoryAdjustment->item) {
            return null;
        }
        return $this->item($inventoryAdjustment->item, new InventoryAdjustmentTransformer());
    }

    /**
     * @param InventoryAdjustment $inventoryAdjustment
     * @return Item|null
     */
    public function includeUser(InventoryAdjustment $inventoryAdjustment): ?Item
    {
        if (!$inventoryAdjustment->user) {
            return null;
        }
        return $this->item($inventoryAdjustment->user, new InventoryAdjustmentTransformer());
    }
}
