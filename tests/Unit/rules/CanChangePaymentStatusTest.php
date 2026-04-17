<?php
namespace Tests\Unit\rules;

use App\Http\Rules\CanChangePaymentStatus;
use Tests\TestCase;
use App\Models\Payment\Payment;

class CanChangePaymentStatusTest extends TestCase
{
   public function testPasses()
    {
        $item = Payment::factory()->create();
        $rule = new CanChangePaymentStatus($item->status);
        $this->assertTrue($rule->passes('test', 1));
    }

    public function testMessage()
    {
        $item = Payment::factory()->create();
        $rule = new CanChangePaymentStatus($item->status);
        $this->assertIsString($rule->message());
    }

    public function testGetValidationErrorKey()
    {
        $item = Payment::factory()->create();
        $rule = new CanChangePaymentStatus($item->status);
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
