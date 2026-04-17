<?php

namespace Tests\Unit\rules;

use App\Helpers\RandomHelper;
use App\Http\Rules\SerialLength;
use App\Models\Item\Item;
use Tests\TestCase;

class SerialLengthTest extends TestCase
{
    public function testRules()
    {
        $item = Item::factory()->create(['required_serial_length' => 20]);
        $serialCode = RandomHelper::generateSerial($item->required_serial_length);
        $result = (new SerialLength($item->sku))->passes('', $serialCode);

        $this->assertIsBool($result);
    }
}
