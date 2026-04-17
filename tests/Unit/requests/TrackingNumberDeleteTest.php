<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\TrackingNumber\TrackingNumberDelete;
use Tests\TestCase;

class TrackingNumberDeleteTest extends TestCase
{

    public function testRules()
    {
        $result = (new TrackingNumberDelete())->rules();

        $this->assertIsArray($result);
    }
}
