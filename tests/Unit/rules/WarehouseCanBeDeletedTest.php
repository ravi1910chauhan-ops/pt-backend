<?php

namespace Tests\Unit\rules;

use App\Http\Rules\WarehouseCanBeDeleted;
use App\Models\Warehouse\Warehouse;
use Tests\TestCase;

class WarehouseCanBeDeletedTest extends TestCase
{
    public function testRules()
    {
        $warehouse = Warehouse::factory()->create();
        $result = (new WarehouseCanBeDeleted())->passes('', $warehouse->id);

        $this->assertIsBool($result);
        
        $this->assertIsString((new WarehouseCanBeDeleted())->message());
        
        $this->assertIsString((new WarehouseCanBeDeleted())->getValidationErrorKey());
    }
}
