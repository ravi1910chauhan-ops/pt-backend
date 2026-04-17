<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Item\ItemDelete;
use Tests\TestCase;

class ItemDeleteTest extends TestCase
{
    public function testRules()
    {
        $result = (new ItemDelete())->rules();

        $this->assertIsArray($result);
    }
}
