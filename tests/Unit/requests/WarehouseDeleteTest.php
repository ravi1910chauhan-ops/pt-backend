<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Warehouse\WarehouseDelete;
use Tests\TestCase;

class WarehouseDeleteTest extends TestCase
{
    public function testRules()
    {
        $result = (new WarehouseDelete())->rules();

        $this->assertIsArray($result);
    }
}
