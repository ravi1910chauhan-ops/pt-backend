<?php

namespace Tests\Unit\resources;

use App\Http\Resources\Api\Inventory\InventoryAdjustmentTotalResource;
use App\Models\Inventory\InventoryAdjustment;
use App\Models\Item\Item;
use App\Models\Warehouse\Warehouse;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class InventoryAdjustmentTotalResourceTest extends TestCase
{
    public function testToArray()
    {
        $this->seed();
        $item = Item::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $inventoryAdjustment = InventoryAdjustment::factory()
            ->create(['warehouse_id' => $warehouse->id, 'item_id' => $item->id]);

        $request = Mockery::mock(Request::class);
        $result = (new InventoryAdjustmentTotalResource($inventoryAdjustment))->toArray($request);

        $this->assertIsArray($result);
    }
}
