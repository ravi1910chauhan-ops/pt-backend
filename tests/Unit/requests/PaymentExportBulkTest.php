<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Payment\PaymentExportBulk;
use Tests\TestCase;

class PaymentExportBulkTest extends TestCase
{
    
    public function testRules()
    {
        $result = (new PaymentExportBulk())->rules();

        $this->assertIsArray($result);
    }
}
