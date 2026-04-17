<?php
namespace Tests\Unit\filters;

use Tests\TestCase;
use App\ModelFilters\WarehouseFilter;
use App\Models\Warehouse\Warehouse;

class WarehouseFilterTest extends TestCase
{
    public function testAll()
    {
        $query = Warehouse::filter([]);
        $result = (new WarehouseFilter($query))->search('test');

        $this->assertNull($result);
        
        $result = (new WarehouseFilter($query))->onlyEnabled('test');

        $this->assertNull($result);
    }
}
