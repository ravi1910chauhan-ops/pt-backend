<?php

namespace Tests\Unit\rules;

use Tests\TestCase;
use App\Http\Rules\UniqueNotCurrent;
use App\Models\Item\Item;


class UniqueNotCurrentTest extends TestCase
{
    
    public function testPasses()
    {
        $model = new Item;
        $rule = new UniqueNotCurrent($model, 'items');
        $this->assertTrue($rule->passes('test', 'test12345678'));
    }
    
    public function testMessage()
    {
        $model = new Item;
        $rule = new UniqueNotCurrent($model, 'items');
        $this->assertIsString($rule->message());
    }
    
    public function testGetValidationErrorKey()
    {
        $model = new Item;
        $rule = new UniqueNotCurrent($model, 'items');
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
