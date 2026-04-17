<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Warehouse\WarehouseCreate;
use Tests\TestCase;

class WarehouseCreateTest extends TestCase
{
    public function testRules()
    {
        $result = (new WarehouseCreate())->rules();

        $this->assertIsArray($result);
    }
}
