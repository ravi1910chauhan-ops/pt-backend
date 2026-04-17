<?php
namespace Tests\Unit\services;

use App\Exceptions\ErrorMessage;
use Tests\TestCase;
use App\Validators\ErrorList;

class ErrorMessageTest extends TestCase
{

    public function testAll()
    {
        $error = new ErrorMessage('test', ErrorList::BOOLEAN_INVALID, ['test']);

        $this->assertIsString($error->getMessage());
        $this->assertIsInt($error->getCode());
        $this->assertIsArray($error->getParams());
        $this->assertIsObject($error->setParams(['test']));
        
    }
}
