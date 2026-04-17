<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\TrackingNumber\RejectTrackingNumber;
use Tests\TestCase;

class RejectTrackingNumberTest extends TestCase
{

    public function testRules()
    {
        $result = (new RejectTrackingNumber())->rules();

        $this->assertIsArray($result);
    }
}
