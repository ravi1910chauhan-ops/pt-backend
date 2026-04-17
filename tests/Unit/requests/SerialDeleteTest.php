<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Serial\SerialDelete;
use Tests\TestCase;

class SerialDeleteTest extends TestCase
{
    public function testRules()
    {
        $result = (new SerialDelete())->rules();

        $this->assertIsArray($result);
    }
}
