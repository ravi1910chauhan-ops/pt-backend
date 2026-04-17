<?php
namespace Tests\Unit\rules;

use App\Http\Rules\WarehouseCanBeDefault;
use App\Models\Warehouse\Warehouse;
use Tests\TestCase;

class WarehouseCanBeDefaultTest extends TestCase
{
    public function testRules()
    {
        $warehouse = Warehouse::factory()->create();
        $result = (new WarehouseCanBeDefault($warehouse))->passes('', $warehouse->warehouse_id);

        $this->assertIsBool($result);
        
        $this->assertIsString((new WarehouseCanBeDefault($warehouse))->message());
        
        $this->assertIsString((new WarehouseCanBeDefault($warehouse))->getValidationErrorKey());
    }
}
