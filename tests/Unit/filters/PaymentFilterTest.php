<?php

namespace Tests\Unit\filters;

use App\ModelFilters\PaymentFilter;
use App\Models\Payment\Payment;
use Tests\TestCase;

class PaymentFilterTest extends TestCase
{
    public function testStatus()
    {
        $query = Payment::filter([]);
        $result = (new PaymentFilter($query))->status('1,2');

        $this->assertNull($result);
    }

    public function testType()
    {
        $query = Payment::filter([]);
        $result = (new PaymentFilter($query))->type('1,2');

        $this->assertNull($result);
    }

    public function testCreated()
    {
        $query = Payment::filter([]);
        $result = (new PaymentFilter($query))->createdDate('1234,1234');

        $this->assertNull($result);
    }
    
    public function testReceipt()
    {
        $query = Payment::filter([]);
        $result = (new PaymentFilter($query))->receipt(true);

        $this->assertNull($result);
    }
    
    public function testBuyerIds()
    {
        $query = Payment::filter([]);
        $result = (new PaymentFilter($query))->buyerIds('1,2');

        $this->assertNull($result);
    }
    
    public function testrole()
    {
        $query = Payment::filter([]);
        $result = (new PaymentFilter($query))->role('1,2');

        $this->assertNull($result);
    }
    
    public function testSentDate()
    {
        $query = Payment::filter([]);
        $result = (new PaymentFilter($query))->sentDate('1234,1234');

        $this->assertNull($result);
    }
}
