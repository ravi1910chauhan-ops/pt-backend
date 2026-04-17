<?php

namespace Tests\Unit\rules;

use Tests\TestCase;
use App\Http\Rules\UniqueCheckNumber;
use App\Models\Payment\Payment;

class UniqueCheckNumberTest extends TestCase
{
    
    public function testPasses()
    {
        $model = new Payment;
        $rule = new UniqueCheckNumber($model->type, $model);
        $this->assertTrue($rule->passes('test', '1234'));
    }
    
    public function testMessage()
    {
        $model = new Payment;
        $rule = new UniqueCheckNumber($model->type, $model);
        $this->assertIsString($rule->message());
    }
    
    public function testGetValidationErrorKey()
    {
        $model = new Payment;
        $rule = new UniqueCheckNumber($model->type, $model);
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
