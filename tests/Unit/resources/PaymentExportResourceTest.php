<?php

namespace Tests\Unit\resources;

use App\Http\Resources\Api\Csv\Payment\PaymentExportResource;
use App\Models\Payment\Payment;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class PaymentExportResourceTest extends TestCase
{
    public function testToArray()
    {
        $this->seed();
        $image = Payment::factory()->create();
        $request = Mockery::mock(Request::class);
        $result = (new PaymentExportResource($image))->toArray($request);

        $this->assertIsArray($result);
    }
}
