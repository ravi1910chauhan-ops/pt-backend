<?php
namespace Tests\Unit\rules;

use App\Http\Rules\MaxInventoryQuantity;
use Tests\TestCase;

class MaxInventoryQuantityTest extends TestCase
{
    public function testPasses()
    {
        $rule = new MaxInventoryQuantity(1, ['itemId' => 1, 'quantity' => 1]);
        $this->assertFalse($rule->passes('test', 1));
    }

    public function testMessage()
    {
        $rule = new MaxInventoryQuantity(1, ['itemId' => 1, 'quantity' => 1]);
        $this->assertIsString($rule->message());
    }

    public function testGetValidationErrorKey()
    {
        $rule = new MaxInventoryQuantity(1, ['itemId' => 1, 'quantity' => 1]);
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
