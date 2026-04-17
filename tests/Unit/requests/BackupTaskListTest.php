<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Backup\BackupTaskList;
use Tests\TestCase;

class BackupTaskListTest extends TestCase
{
    public function testRules()
    {
        $result = (new BackupTaskList())->rules();

        $this->assertIsArray($result);
    }

    public function testGetFieldName()
    {
        $value = (new BackupTaskList())->getFieldName(BackupTaskList::SORT_BY_ID_ASC);

        $this->assertTrue($value === 'id');
    }
}
