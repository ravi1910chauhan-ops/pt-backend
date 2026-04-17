<?php

namespace Tests\Unit\resources;

use App\Http\Resources\Api\Payment\PaymentResource;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;
use App\Models\Payment\Payment;

class PaymentResourceTest extends TestCase
{
    public function testToArray()
    {
        $this->seed();
        $user = Payment::factory()->create();
        $request = Mockery::mock(Request::class);
        $result = (new PaymentResource($user))->toArray($request);

        $this->assertIsArray($result);
    }
}
