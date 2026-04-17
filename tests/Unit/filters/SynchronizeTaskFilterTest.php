<?php

namespace Tests\Unit\filters;

use App\ModelFilters\SynchronizeTaskFilter;
use App\Models\Synchronize\SynchronizeTask;
use Tests\TestCase;

class SynchronizeTaskFilterTest extends TestCase
{
    public function testStatus()
    {
        $query = SynchronizeTask::filter([]);
        $result = (new SynchronizeTaskFilter($query))->status(SynchronizeTask::STATUS_IN_PROCESS);

        $this->assertNull($result);
    }

    public function testType()
    {
        $query = SynchronizeTask::filter([]);
        $result = (new SynchronizeTaskFilter($query))->taskType(SynchronizeTask::TASK_SYNCHRONIZE_ITEM);

        $this->assertNull($result);
    }
}
