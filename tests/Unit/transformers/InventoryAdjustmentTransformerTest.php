<?php

namespace Tests\Unit\transformers;

use App\Models\Inventory\InventoryAdjustment;
use App\Models\Item\Item;
use App\Models\Warehouse\Warehouse;
use App\Transformers\InventoryAdjustmentTransformer;
use Tests\TestCase;

class InventoryAdjustmentTransformerTest extends TestCase
{
    public function testTransform()
    {
        $this->seed();
        $warehouse = Warehouse::factory()->create([]);
        $item = Item::factory()->create([]);
        $inventoryAdjustment = InventoryAdjustment::factory()
            ->create(['warehouse_id' => $warehouse->id, 'item_id' => $item->id,]);
        $result = (new InventoryAdjustmentTransformer())->transform($inventoryAdjustment);

        $this->assertIsArray($result);
    }
}
