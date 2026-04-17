<?php

namespace Tests\Unit\filters;

use App\ModelFilters\BackupTaskFilter;
use App\Models\Backup\BackupTask;
use Tests\TestCase;

class BackupTaskFilterTest extends TestCase
{
    public function testStatus()
    {
        $query = BackupTask::filter([]);
        $result = (new BackupTaskFilter($query))->status(BackupTask::STATUS_DONE);

        $this->assertNull($result);
    }

    public function testSearch()
    {
        $query = BackupTask::filter([]);
        $result = (new BackupTaskFilter($query))->search('test');

        $this->assertNull($result);
    }

    public function testTaskType()
    {
        $query = BackupTask::filter([]);
        $result = (new BackupTaskFilter($query))->taskType(BackupTask::TASK_BACKUP);

        $this->assertNull($result);
    }
}
