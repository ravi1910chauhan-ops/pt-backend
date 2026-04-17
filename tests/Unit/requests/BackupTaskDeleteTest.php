<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Backup\BackupTaskDelete;
use Tests\TestCase;

class BackupTaskDeleteTest extends TestCase
{
    public function testRules()
    {
        $result = (new BackupTaskDelete())->rules();

        $this->assertIsArray($result);
    }
}
