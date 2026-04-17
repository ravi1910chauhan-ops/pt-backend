<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Item\CheckUpc;
use Tests\TestCase;

class CheckUpcTest extends TestCase
{
    public function testRules()
    {
        $result = (new CheckUpc())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new CheckUpc())->authorize();

        $this->assertTrue($result);
    }
}
