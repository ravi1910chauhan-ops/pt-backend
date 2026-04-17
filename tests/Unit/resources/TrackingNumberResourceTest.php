<?php
namespace Tests\Unit\resources;

use App\Models\TrackingNumber\TrackingNumber;
use Tests\TestCase;
use Mockery;
use App\Http\Resources\Api\TrackingNumber\TrackingNumberResource;

class TrackingNumberResourceTest  extends TestCase
{

    public function testToArray()
    {
        $this->seed();
        $item = TrackingNumber::factory()->create();
        $request = Mockery::mock(Request::class);
        $result = (new TrackingNumberResource($item))->toArray($request);

        $this->assertIsArray($result);
    }
}
