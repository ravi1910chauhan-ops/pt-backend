<?php
namespace Tests\Unit\filters;

use Tests\TestCase;
use App\ModelFilters\ReceiptFilter;
use App\Models\Receipt\Receipt;

class ReceiptFilterTest extends TestCase
{
    public function testAll()
    {
        $query = Receipt::filter([]);
        $result = (new ReceiptFilter($query))->receiptType('test');

        $this->assertNull($result);
        
        $result = (new ReceiptFilter($query))->upc('test');

        $this->assertNull($result);
    }
}
