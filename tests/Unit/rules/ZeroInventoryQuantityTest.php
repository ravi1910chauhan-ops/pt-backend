<?php
namespace Tests\Unit\rules;

use App\Http\Rules\ZeroInventoryQuantity;
use Tests\TestCase;

class ZeroInventoryQuantityTest extends TestCase
{
    public function testPasses()
    {
        $rule = new ZeroInventoryQuantity(1, ['itemId' => 1, 'quantity' => 1]);
        $this->assertFalse($rule->passes('test', 1));
    }

    public function testMessage()
    {
        $rule = new ZeroInventoryQuantity(1, ['itemId' => 1, 'quantity' => 1]);
        $this->assertIsString($rule->message());
    }

    public function testGetValidationErrorKey()
    {
        $rule = new ZeroInventoryQuantity(1, ['itemId' => 1, 'quantity' => 1]);
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
