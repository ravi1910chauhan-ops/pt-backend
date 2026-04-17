<?php
namespace Tests\Unit\rules;

use App\Http\Rules\WarehouseUnique;
use App\Models\Warehouse\Warehouse;
use Tests\TestCase;

class WarehouseUniqueTest extends TestCase
{
    public function testRules()
    {
        $warehouse = Warehouse::factory()->create();
        $result = (new WarehouseUnique($warehouse))->passes('', $warehouse->warehouse_id);

        $this->assertIsBool($result);
        
        $this->assertIsString((new WarehouseUnique($warehouse))->message());
        
        $this->assertIsString((new WarehouseUnique($warehouse))->getValidationErrorKey());
    }
}
