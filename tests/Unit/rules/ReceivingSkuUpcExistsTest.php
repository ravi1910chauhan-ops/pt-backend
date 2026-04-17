<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace Tests\Unit\rules;

use App\Models\Item\Item;
use Tests\TestCase;
use App\Http\Rules\ReceivingSkuUpcExists;

class ReceivingSkuUpcExistsTest extends TestCase
{
    public function testRules()
    {
        $item = Item::factory()->create();
        $result = (new ReceivingSkuUpcExists())->passes('', $item->sku);

        $this->assertIsBool($result);
        
        $this->assertIsString((new ReceivingSkuUpcExists())->message());
        
        $this->assertIsString((new ReceivingSkuUpcExists())->getValidationErrorKey());
    }
}
