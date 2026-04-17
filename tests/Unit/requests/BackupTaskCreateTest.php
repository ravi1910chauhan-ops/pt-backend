<?php
namespace Tests\Unit\requests;

use App\Http\Requests\Api\Backup\BackupTaskCreate;
use Tests\TestCase;

class BackupTaskCreateTest extends TestCase
{
    public function testRules()
    {
        $result = (new BackupTaskCreate())->rules();

        $this->assertIsArray($result);
    }
}
