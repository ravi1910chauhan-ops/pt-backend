<?php
namespace Tests\Unit\rules;

use Tests\TestCase;
use App\Http\Rules\MinMaxZeroNumber;

class MinMaxZeroNumberTest extends TestCase
{
    public function testPasses()
    {
        $rule = new MinMaxZeroNumber(1, 10);
        $this->assertTrue($rule->passes('test', 10));
        $this->assertFalse($rule->passes('test', -10));
        $this->assertFalse($rule->passes('test', 20));
    }

    public function testMessage()
    {
        $rule = new MinMaxZeroNumber(1, 10);
        $this->assertIsString($rule->message());
    }

    public function testGetValidationErrorKey()
    {
        $rule = new MinMaxZeroNumber(1, 10);
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
