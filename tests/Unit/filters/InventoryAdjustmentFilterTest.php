<?php
namespace Tests\Unit\filters;

use Tests\TestCase;
use App\ModelFilters\InventoryAdjustmentFilter;
use App\Models\Inventory\InventoryAdjustment;

class InventoryAdjustmentFilterTest extends TestCase
{
    public function testAll()
    {
        $query = InventoryAdjustment::filter([]);
        $result = (new InventoryAdjustmentFilter($query))->search('test');

        $this->assertNull($result);
    }
}
