<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\StaticPage\StaticPageList;
use Tests\TestCase;

class StaticPageListTest extends TestCase
{
    public function testRules()
    {
        $result = (new StaticPageList())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new StaticPageList())->authorize();

        $this->assertTrue($result);
    }
}
