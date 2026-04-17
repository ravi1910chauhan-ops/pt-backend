<?php

namespace Tests\Unit\requests;
;
use App\Http\Requests\Api\Item\ItemCreate;
use Tests\TestCase;

class ItemCreateTest extends TestCase
{
    public function testRules()
    {
        $result = (new ItemCreate())->rules();

        $this->assertIsArray($result);
    }
}
