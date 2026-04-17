<?php

namespace Tests\Unit\resources;

use App\Http\Resources\Api\Receipt\ReceiptResource;
use App\Models\Receipt\Receipt;
use Illuminate\Http\Request;
use Tests\TestCase;
use Mockery;

class ReceiptResourceTest  extends TestCase
{

    public function testToArray()
    {
        $this->seed();
        $receipt = Receipt::factory()->create();
        $request = Mockery::mock(Request::class);
        $result = (new ReceiptResource($receipt))->toArray($request);

        $this->assertIsArray($result);
    }
}
