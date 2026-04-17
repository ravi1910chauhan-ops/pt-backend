<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\TrackingNumber\InvoiceTrackingNumberCreate;
use Tests\TestCase;

class InvoiceTrackingNumberCreateTest extends TestCase
{
    public function testRules()
    {
        $result = (new InvoiceTrackingNumberCreate())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new InvoiceTrackingNumberCreate())->authorize();

        $this->assertTrue($result);
    }
}
