<?php
namespace Tests\Unit\resources;

use App\Models\CreditCharge\CreditCharge;
use App\Http\Resources\Api\CreditCharge\CreditChargeTotalResource;
use Tests\TestCase;
use Mockery;

class CreditChargeTotalResourceTest extends TestCase
{
    public function testToArray()
    {
        $this->seed();
        $model = CreditCharge::factory()->create();
        $request = Mockery::mock(Request::class);
        $result = (new CreditChargeTotalResource($model))->toArray($request);

        $this->assertIsArray($result);
    }
}
