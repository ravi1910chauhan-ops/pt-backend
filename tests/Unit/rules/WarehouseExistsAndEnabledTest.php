<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace Tests\Unit\rules;

use Tests\TestCase;
use App\Http\Rules\WarehouseExistsAndEnabled;
use App\Models\Warehouse\Warehouse;

class WarehouseExistsAndEnabledTest extends TestCase
{
    public function testRules()
    {
        $warehouse = Warehouse::factory()->create();
        $result = (new WarehouseExistsAndEnabled())->passes('', $warehouse->id);

        $this->assertIsBool($result);
        
        $this->assertIsString((new WarehouseExistsAndEnabled())->message());
        
        $this->assertIsString((new WarehouseExistsAndEnabled())->getValidationErrorKey());
    }
}
