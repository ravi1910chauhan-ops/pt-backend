<?php
namespace Tests\Unit\rules;

use App\Http\Rules\CanRestoreBackup;
use Tests\TestCase;

class CanRestoreBackupTest extends TestCase
{
   public function testPasses()
    {
        $rule = new CanRestoreBackup();
        $this->assertFalse($rule->passes('test', 1));
    }

    public function testMessage()
    {
        $rule = new CanRestoreBackup();
        $this->assertIsString($rule->message());
    }

    public function testGetValidationErrorKey()
    {
        $rule = new CanRestoreBackup();
        $this->assertIsString($rule->getValidationErrorKey());
    }
}
