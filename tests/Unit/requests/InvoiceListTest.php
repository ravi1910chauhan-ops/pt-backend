<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Invoice\InvoiceList;
use Tests\TestCase;

class InvoiceListTest extends TestCase
{
    public function testRules()
    {
        $result = (new InvoiceList())->rules();

        $this->assertIsArray($result);
    }
    
    public function testGetFieldName()
    {
        $value = (new InvoiceList())->getFieldName(InvoiceList::SORT_BY_ID_ASC);
        
        $this->assertTrue($value === 'id');
    }
}
