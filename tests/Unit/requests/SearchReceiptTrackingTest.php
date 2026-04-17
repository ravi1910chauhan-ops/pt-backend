<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Receipt\SearchReceiptTracking;
use Tests\TestCase;

class SearchReceiptTrackingTest extends TestCase
{
    public function testRules()
    {
        $result = (new SearchReceiptTracking())->rules();

        $this->assertIsArray($result);
    }
}
