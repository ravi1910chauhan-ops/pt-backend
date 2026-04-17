<?php

namespace Tests\Unit\services;

use App\Services\File\FileService;
use Tests\TestCase;

class FileServiceTest extends TestCase
{
    public function testBackupLink()
    {
        $this->seed();
        $service = new FileService();

        $result = $service->getLink('test');
        $this->assertNotNull($result);
    }
}
