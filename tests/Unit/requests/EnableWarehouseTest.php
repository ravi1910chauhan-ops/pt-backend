<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Warehouse\EnableWarehouse;
use Tests\TestCase;

class EnableWarehouseTest extends TestCase
{
    public function testRules()
    {
        $result = (new EnableWarehouse())->rules();

        $this->assertIsArray($result);
    }
}
