<?php

namespace Tests\Unit\rules;

use App\Models\Payment\Payment;
use Tests\TestCase;
use App\Http\Rules\CanExportPaymentBulk;

class CanExportPaymentBulkTest extends TestCase
{
   public function testPasses()
    {
        $this->seed();
        $item = Payment::factory()->create();
        $rule = new CanExportPaymentBulk();
        $this->assertTrue($rule->passes('ids', [$item->id]));
    }

    public function testMessage()
    {
        $rule = new CanExportPaymentBulk();
        $this->assertIsString($rule->message());
    }

    public function testGetValidationErrorKey()
    {
        $rule = new CanExportPaymentBulk();
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
