<?php
namespace Tests\Unit\rules;

use App\Http\Rules\CanChangePaymentBulk;
use Tests\TestCase;
use App\Models\Payment\Payment;

class CanChangePaymentBulkTest extends TestCase
{
   public function testPasses()
    {
        $this->seed();
        $item = Payment::factory()->create();
        $rule = new CanChangePaymentBulk();
        $this->assertTrue($rule->passes('ids', [$item->id]));
    }

    public function testMessage()
    {
        $rule = new CanChangePaymentBulk();
        $this->assertIsString($rule->message());
    }

    public function testGetValidationErrorKey()
    {
        $rule = new CanChangePaymentBulk();
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
