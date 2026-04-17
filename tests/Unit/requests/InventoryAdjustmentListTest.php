<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Inventory\InventoryAdjustmentList;
use Tests\TestCase;

class InventoryAdjustmentListTest extends TestCase
{
    public function testRules()
    {
        $result = (new InventoryAdjustmentList())->rules();

        $this->assertIsArray($result);
    }

    public function testAuthorize()
    {
        $result = (new InventoryAdjustmentList())->authorize();

        $this->assertTrue($result);
    }
}
