<?php
namespace Tests\Unit\resources;

use App\Models\CreditCharge\CreditCharge;
use App\Http\Resources\Api\CreditCharge\CreditChargeResource;
use Tests\TestCase;
use Mockery;

class CreditChargeResourceTest extends TestCase
{
    public function testToArray()
    {
        $this->seed();
        $model = CreditCharge::factory()->create();
        $request = Mockery::mock(Request::class);
        $result = (new CreditChargeResource($model))->toArray($request);

        $this->assertIsArray($result);
    }
}
