<?php

namespace Tests\Unit\resources;

use App\Http\Resources\Api\Csv\Invoice\InvoiceExportResource;
use App\Models\Invoice\Invoice;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class InvoiceExportResourceTest extends TestCase
{
    public function testToArray()
    {
        $this->seed();
        $image = Invoice::factory()->create();
        $request = Mockery::mock(Request::class);
        $result = (new InvoiceExportResource($image))->toArray($request);

        $this->assertIsArray($result);
    }
}
