<?php

namespace Tests\Unit\resources;

use App\Http\Resources\Api\Csv\Item\ItemCsvResource;
use App\Models\Item\Item;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class ItemExportResourceTest extends TestCase
{
    public function testToArray()
    {
        $this->seed();
        $image = Item::factory()->create();
        $request = Mockery::mock(Request::class);
        $result = (new ItemCsvResource($image))->toArray($request);

        $this->assertIsArray($result);
    }
}
