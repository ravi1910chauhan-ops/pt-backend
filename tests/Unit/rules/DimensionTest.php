<?php

namespace Tests\Unit\rules;

use Tests\TestCase;
use App\Http\Rules\Dimension;

class DimensionTest extends TestCase
{

    public function testPasses()
    {
        $rule = new Dimension;
        $this->assertTrue($rule->passes('test', '10 - 10 - 10'));
        $this->assertFalse($rule->passes('test', '10 - 10 - abc'));
        $this->assertFalse($rule->passes('test', '10'));
    }

    public function testMessage()
    {
        $rule = new Dimension;
        $this->assertIsString($rule->message());
    }

    public function testGetValidationErrorKey()
    {
        $rule = new Dimension;
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
