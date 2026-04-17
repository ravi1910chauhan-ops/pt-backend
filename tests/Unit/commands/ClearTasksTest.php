<?php
namespace Tests\Unit\commands;

use Tests\TestCase;

class ClearTasksTest extends TestCase
{
   public function testPasses()
    {
        $this->artisan('clear:tasks')->assertExitCode(0);
    }
}
