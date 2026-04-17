<?php

namespace Tests\Unit\resources;

use App\Http\Resources\Api\Image\ImageResource;
use App\Models\Image\Image;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class ImageResourceTest extends TestCase
{
    public function testToArray()
    {
        $image = Image::factory()->create();
        Image::factory(['parent_id' => $image->id])->create();
        $request = Mockery::mock(Request::class);
        $result = (new ImageResource($image))->toArray($request);

        $this->assertIsArray($result);
    }
}
