<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Item\EnableItem;
use Tests\TestCase;

class EnableItemTest extends TestCase
{
    public function testRules()
    {
        $result = (new EnableItem())->rules();

        $this->assertIsArray($result);
    }
}
