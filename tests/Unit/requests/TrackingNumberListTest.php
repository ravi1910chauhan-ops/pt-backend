<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\TrackingNumber\TrackingNumberList;
use Tests\TestCase;

class TrackingNumberListTest extends TestCase
{
    public function testRules()
    {
        $result = (new TrackingNumberList())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new TrackingNumberList())->authorize();

        $this->assertTrue($result);
    }
    
    public function testGetFieldName()
    {
        $value = (new TrackingNumberList())->getFieldName(TrackingNumberList::SORT_BY_ID_ASC);
        
        $this->assertTrue($value === 'id');
    }
    
    public function testGetSortOrder()
    {
        $value = (new TrackingNumberList())->getSortOrder();
        
        $this->assertTrue($value === 'ASC');
    }
}