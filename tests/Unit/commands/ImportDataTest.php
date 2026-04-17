<?php
namespace Tests\Unit\commands;

use Tests\TestCase;

class ImportDataTest extends TestCase
{
   public function testPasses()
    {
        $this->artisan('import:data test.csv user')->assertExitCode(0);
    }
}
