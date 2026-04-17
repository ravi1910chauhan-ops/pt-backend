<?php

namespace Tests\Unit\resources;

use App\Http\Resources\Api\StaticPage\StaticPageResource;
use App\Models\StaticPage\StaticPage;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class StaticPageResourceTest extends TestCase
{
    public function testToArray()
    {
        $staticPage = StaticPage::factory()->create();
        $request = Mockery::mock(Request::class);
        $result = (new StaticPageResource($staticPage))->toArray($request);

        $this->assertIsArray($result);
    }
}
