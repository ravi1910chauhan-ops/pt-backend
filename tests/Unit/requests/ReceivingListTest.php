<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Receiving\ReceivingList;
use Tests\TestCase;

class ReceivingListTest extends TestCase
{
    public function testRules()
    {
        $result = (new ReceivingList())->rules();

        $this->assertIsArray($result);
    }
    
    public function testGetFieldName()
    {
        $value = (new ReceivingList())->getFieldName(ReceivingList::SORT_BY_ID_ASC);
        
        $this->assertTrue($value === 'id');
    }
}

