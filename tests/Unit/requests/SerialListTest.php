<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Serial\SerialList;
use Tests\TestCase;

class SerialListTest extends TestCase
{
    public function testRules()
    {
        $result = (new SerialList())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new SerialList())->authorize();

        $this->assertTrue($result);
    }
}
