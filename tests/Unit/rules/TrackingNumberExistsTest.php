<?php
namespace Tests\Unit\rules;

use App\Http\Rules\TrackingNumberExists;
use Tests\TestCase;

class TrackingNumberExistsTest extends TestCase
{

    public function testPasses()
    {
        $this->seed();
        $rule = new TrackingNumberExists();
        $this->assertTrue($rule->passes('trackingNumber', '123456'));
    }

    public function testMessage()
    {
        $rule = new TrackingNumberExists();
        $this->assertIsString($rule->message());
    }

    public function testGetValidationErrorKey()
    {
        $rule = new TrackingNumberExists();
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
