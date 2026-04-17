<?php

namespace Tests\Unit\filters;

use Tests\TestCase;
use App\ModelFilters\InvoiceFilter;
use App\Models\Invoice\Invoice;

class InvoiceFilterTest extends TestCase
{
    public function testAll()
    {
        $query = Invoice::filter([]);
        $result = (new InvoiceFilter($query))->status(Invoice::STATUS_SALES_ORDER);

        $this->assertNull($result);
    }
}
