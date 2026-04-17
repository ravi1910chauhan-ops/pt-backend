<?php
namespace Tests\Unit\filters;

use Tests\TestCase;
use App\ModelFilters\ItemFilter;
use App\Models\Item\Item;

class ItemFilterTest extends TestCase
{
    public function testAll()
    {
        $this->seed();
        $query = Item::filter([]);
        
        $result = (new ItemFilter($query))->search('test');
        $this->assertNull($result);
        
        $result = (new ItemFilter($query))->sku('test');
        $this->assertNull($result);
        
        $result = (new ItemFilter($query))->upc('test');
        $this->assertNull($result);
        
        $result = (new ItemFilter($query))->status(Item::STATUS_ENABLED);
        $this->assertNull($result);
        
        $result = (new ItemFilter($query))->warehouseId(1);
        $this->assertNull($result);
        
        $result = (new ItemFilter($query))->itemIds('1');
        $this->assertNull($result);
    }
}
