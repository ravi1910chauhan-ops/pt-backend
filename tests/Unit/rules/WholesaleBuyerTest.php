<?php
namespace Tests\Unit\rules;

use App\Http\Rules\WholesaleBuyer;
use Tests\TestCase;

class WholesaleBuyerTest extends TestCase
{
   public function testPasses()
    {
        $rule = new WholesaleBuyer();
        $this->assertFalse($rule->passes('role_id', 6));
    }

    public function testMessage()
    {
        $rule = new WholesaleBuyer();
        $this->assertIsString($rule->message());
    }

    public function testGetValidationErrorKey()
    {
        $rule = new WholesaleBuyer();
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
