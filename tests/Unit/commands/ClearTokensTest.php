<?php
namespace Tests\Unit\commands;

use Tests\TestCase;

class ClearTokensTest extends TestCase
{
   public function testPasses()
    {
        $this->artisan('clear:tokens')->assertExitCode(0);
    }
}
