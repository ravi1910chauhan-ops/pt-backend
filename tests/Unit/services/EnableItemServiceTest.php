<?php

namespace Tests\Unit\services;

use App\Models\Item\Item;
use App\Services\Item\EnableItemService;
use Tests\TestCase;

class EnableItemServiceTest extends TestCase
{
    public function testSendCode()
    {
        $item = Item::factory()->create();

        $result = (new EnableItemService())->enable($item, true);

        $this->assertEquals(true, $result);
    }
}
