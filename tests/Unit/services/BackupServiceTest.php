<?php
namespace Tests\Unit\services;

use Tests\TestCase;
use App\Services\Backup\BackupService;


class BackupServiceTest extends TestCase
{
    public function testCreate()
    {
        $model = (new BackupService())->create();
        $this->assertNotNull($model);
    }

    public function testRestore()
    {
        $model = (new BackupService())->create();
        $result = (new BackupService())->restore($model);
        $this->assertNotNull($result);
    }
}
