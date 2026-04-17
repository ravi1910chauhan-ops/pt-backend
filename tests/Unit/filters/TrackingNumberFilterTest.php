<?php
namespace Tests\Unit\filters;

use Tests\TestCase;
use App\ModelFilters\TrackingNumberFilter;
use App\Models\TrackingNumber\TrackingNumber;

class TrackingNumberFilterTest extends TestCase
{
    public function testAll()
    {
        $query = TrackingNumber::filter([]);
        $result = (new TrackingNumberFilter($query))->trackingNumber('test');

        $this->assertNull($result);
    }
}
