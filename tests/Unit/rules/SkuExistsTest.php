<?php
namespace Tests\Unit\rules;

use App\Http\Rules\SkuExists;
use Tests\TestCase;

class SkuExistsTest extends TestCase
{
    public function testPasses()
    {
        $this->seed();
        $rule = new SkuExists();
        $this->assertTrue($rule->passes('sku', '123456'));
    }

    public function testMessage()
    {
        $rule = new SkuExists();
        $this->assertIsString($rule->message());
    }

    public function testGetValidationErrorKey()
    {
        $rule = new SkuExists();
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
