<?php
namespace Tests\Unit\rules;

use App\Http\Rules\CanChangePayment;
use Tests\TestCase;
use App\Models\Payment\Payment;

class CanChangePaymentTest extends TestCase
{
   public function testPasses()
    {
        $this->seed();
        $item = Payment::factory()->create();
        $rule = new CanChangePayment([], $item);
        $this->assertTrue($rule->passes('test', 1));
    }

    public function testMessage()
    {
        $this->seed();
        $item = Payment::factory()->create();
        $rule = new CanChangePayment([], $item);
        $this->assertIsString($rule->message());
    }

    public function testGetValidationErrorKey()
    {
        $this->seed();
        $item = Payment::factory()->create();
        $rule = new CanChangePayment([], $item);
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
