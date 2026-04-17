<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Backup\BackupTaskRestore;
use Tests\TestCase;

class BackupTaskRestoreTest extends TestCase
{
    public function testRules()
    {
        $result = (new BackupTaskRestore())->rules();

        $this->assertIsArray($result);
    }
}
