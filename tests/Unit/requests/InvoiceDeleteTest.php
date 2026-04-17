<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Invoice\InvoiceDelete;
use Tests\TestCase;

class InvoiceDeleteTest extends TestCase
{
    public function testRules()
    {
        $result = (new InvoiceDelete())->rules();

        $this->assertIsArray($result);
    }
}

