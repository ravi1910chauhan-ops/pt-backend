<?php
namespace Tests\Unit\rules;

use App\Http\Rules\WarehouseCanBeDefaultWholesale;
use App\Models\Warehouse\Warehouse;
use Tests\TestCase;

class WarehouseCanBeDefaultWholesaleTest extends TestCase
{
    public function testRules()
    {
        $warehouse = Warehouse::factory()->create();
        $result = (new WarehouseCanBeDefaultWholesale($warehouse))->passes('', $warehouse->warehouse_id);

        $this->assertIsBool($result);
        
        $this->assertIsString((new WarehouseCanBeDefaultWholesale($warehouse))->message());
        
        $this->assertIsString((new WarehouseCanBeDefaultWholesale($warehouse))->getValidationErrorKey());
    }
}
