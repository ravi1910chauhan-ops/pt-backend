<?php

namespace Tests\Unit\rules;


use App\Http\Rules\ItemCanBeDeleted;
use Tests\TestCase;

class ItemCanBeDeletedTest extends TestCase
{
    public function testRules()
    {
        $this->assertIsBool((new ItemCanBeDeleted())->passes('', ''));
        
        $this->assertIsString((new ItemCanBeDeleted())->message());
        
        $this->assertIsString((new ItemCanBeDeleted())->getValidationErrorKey());
    }
}
