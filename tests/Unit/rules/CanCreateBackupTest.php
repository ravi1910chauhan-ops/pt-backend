<?php
namespace Tests\Unit\rules;

use App\Http\Rules\CanCreateBackup;
use Tests\TestCase;

class CanCreateBackupTest extends TestCase
{
   public function testPasses()
    {
        $rule = new CanCreateBackup();
        $this->assertTrue($rule->passes('test', 1));
    }

    public function testMessage()
    {
        $rule = new CanCreateBackup();
        $this->assertIsString($rule->message());
    }

    public function testGetValidationErrorKey()
    {
        $rule = new CanCreateBackup();
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
