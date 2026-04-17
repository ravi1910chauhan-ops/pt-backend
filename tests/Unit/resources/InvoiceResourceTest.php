<?php
namespace Tests\Unit\resources;

use App\Models\Invoice\Invoice;
use Tests\TestCase;
use Illuminate\Http\Request;
use Mockery;
use App\Http\Resources\Api\Invoice\InvoiceResource;

class InvoiceResourceTest extends TestCase
{
    public function testToArray()
    {
        $this->seed();
        $user = Invoice::factory()->create();
        $request = Mockery::mock(Request::class);
        $result = (new InvoiceResource($user))->toArray($request);

        $this->assertIsArray($result);
    }
}
