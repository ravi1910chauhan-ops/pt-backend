<?php

namespace Tests\Unit\requests;

use App\Http\Requests\Api\Backup\BackupTaskList;
use Tests\TestCase;
use App\Http\Requests\Api\CreditCharge\CreditChargeList;

class CreditChargeListTest extends TestCase
{
    public function testRules()
    {
        $result = (new CreditChargeList())->rules();

        $this->assertIsArray($result);
    }

    public function testGetFieldName()
    {
        $value = (new CreditChargeList())->getFieldName(BackupTaskList::SORT_BY_ID_ASC);

        $this->assertTrue($value === 'credit_charges.id');
    }
}
