<?php

namespace Tests\Unit\rules;


use App\Http\Rules\ImageExists;
use Tests\TestCase;

class ImageExistsTest extends TestCase
{
    public function testRules()
    {
        $this->assertIsBool((new ImageExists())->passes('', ''));

        $this->assertIsString((new ImageExists())->message());
        
        $this->assertIsString((new ImageExists())->getValidationErrorKey());
    }
}
