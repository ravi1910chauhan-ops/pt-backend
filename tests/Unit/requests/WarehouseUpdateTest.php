<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Warehouse\WarehouseUpdate;
use Tests\TestCase;

class WarehouseUpdateTest extends TestCase
{
    public function testRules()
    {
        $result = (new WarehouseUpdate())->rules();

        $this->assertIsArray($result);
    }
}
