<?php

namespace Tests\Unit\resources;

use App\Http\Resources\Api\Item\ItemResource;
use App\Models\Item\Item;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class ItemResourceTest extends TestCase
{
    public function testToArray()
    {
        $item = Item::factory()->create();
        $request = Mockery::mock(Request::class);
        $result = (new ItemResource($item))->toArray($request);

        $this->assertIsArray($result);
    }
}
