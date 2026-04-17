<?php
namespace Tests\Unit\rules;

use App\Http\Rules\CanChangeVoidPayment;
use Tests\TestCase;
use App\Models\Item\Item;

class CanChangeVoidPaymentTest extends TestCase
{
   public function testPasses()
    {
        $item = Item::factory()->create();
        $rule = new CanChangeVoidPayment($item);
        $this->assertTrue($rule->passes('test', 1));
    }

    public function testMessage()
    {
        $item = Item::factory()->create();
        $rule = new CanChangeVoidPayment($item);
        $this->assertIsString($rule->message());
    }

    public function testGetValidationErrorKey()
    {
        $item = Item::factory()->create();
        $rule = new CanChangeVoidPayment($item);
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
