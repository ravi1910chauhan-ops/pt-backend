<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Http\Requests\Api\Warehouse\WarehouseList;

class WarehouseListFormRequestTest extends TestCase
{

    public function testGetFieldName()
    {
        $value = (new WarehouseList())->getFieldName(WarehouseList::SORT_BY_WAREHOUSE_ID_ASC);
        
        $this->assertTrue($value === 'warehouse_id');
    }
    
    public function testGetSortOrder()
    {
        $value = (new WarehouseList())->getSortOrder();
        
        $this->assertTrue($value === 'ASC');
    }
}
