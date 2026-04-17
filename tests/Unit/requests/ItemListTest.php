<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Item\ItemList;
use Tests\TestCase;

class ItemListTest extends TestCase
{
    public function testRules()
    {
        $result = (new ItemList())->rules();

        $this->assertIsArray($result);
    }
}
