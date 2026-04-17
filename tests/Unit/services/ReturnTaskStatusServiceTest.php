<?php

namespace Tests\Unit;

use App\Models\ReturnTask\ReturnTask;
use App\Services\ReturnTask\ReturnTaskStatusService;
use Tests\TestCase;

class ReturnTaskStatusServiceTest extends TestCase
{
    /**
     * Scenario: Prepare tasks in all possible statuses then go throught the list
     * of these tasks and try to change its status to every possible status and then check result
     */
    public function testCanChange()
    {
        // Arrange Data
        $this->seed(); // Need it because ReturnTaskFactory is written in a bad way and consists of hardcoded constants
        $statusMap = [
            ReturnTask::STATUS_READY => [
                ReturnTask::STATUS_READY,
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_LABEL,
                ReturnTask::STATUS_DISCARD,
                ReturnTask::STATUS_VOID,
                ReturnTask::STATUS_ADD,
            ],
            ReturnTask::STATUS_HOLD => [
                ReturnTask::STATUS_HOLD,
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_LABEL,
                ReturnTask::STATUS_SENT,
                ReturnTask::STATUS_DISCARD,
                ReturnTask::STATUS_VOID,
                ReturnTask::STATUS_ADD,
            ],
            ReturnTask::STATUS_TICKET => [
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_LABEL,
                ReturnTask::STATUS_SENT,
                ReturnTask::STATUS_DISCARD,
                ReturnTask::STATUS_VOID,
                ReturnTask::STATUS_ADD,
            ],
            ReturnTask::STATUS_LABEL => [
                ReturnTask::STATUS_LABEL,
                ReturnTask::STATUS_HOLD,
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_SENT,
                ReturnTask::STATUS_DISCARD,
                ReturnTask::STATUS_VOID,
                ReturnTask::STATUS_ADD,
            ],
            ReturnTask::STATUS_SENT => [
                ReturnTask::STATUS_SENT,
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_LABEL,
            ],
            ReturnTask::STATUS_DISCARD => [
                ReturnTask::STATUS_DISCARD,
                ReturnTask::STATUS_READY,
                ReturnTask::STATUS_HOLD,
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_LABEL,
                ReturnTask::STATUS_ADD,
            ],
            ReturnTask::STATUS_VOID => [
                ReturnTask::STATUS_VOID,
                ReturnTask::STATUS_READY,
                ReturnTask::STATUS_HOLD,
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_LABEL,
                ReturnTask::STATUS_DISCARD,
                ReturnTask::STATUS_ADD,
            ],
            ReturnTask::STATUS_ADD => [
                ReturnTask::STATUS_ADD,
                ReturnTask::STATUS_READY,
                ReturnTask::STATUS_HOLD,
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_LABEL,
                ReturnTask::STATUS_DISCARD,
            ],
        ];
        $list = [];
        foreach ($statusMap as $status => $allowedList) {
            $list[] = [
                'returnTask' => ReturnTask::factory([
                    'status' => $status,
                ])->create(),
                'allowedList' => $allowedList
            ];
        }

        // Assert
        foreach ($list as $listItem) {
            foreach (ReturnTask::STATUSES as $newStatus) {
                $returnTask = $listItem['returnTask'];
                $currentStatusName = ReturnTask::getStatusName($returnTask->status);
                $newStatusName = ReturnTask::getStatusName($newStatus);

                $canBeChanged = (new ReturnTaskStatusService())->canChangeStatus($returnTask, $newStatus);

                if (in_array($newStatus, $listItem['allowedList'])) {
                    $this->assertTrue($canBeChanged, "from {$currentStatusName} to {$newStatusName}");
                } else {
                    $this->assertFalse($canBeChanged, "from {$currentStatusName} to {$newStatusName}");
                }
            }
        }

        // Assert is not allowed to change to ticket if there is no buyer
        foreach ($list as $listItem) {
            $returnTask = $listItem['returnTask'];

            // is allowed for ticket to ticket
            if ($returnTask->status == ReturnTask::STATUS_TICKET) {
                continue;
            }

            $returnTask->receipt->update(['buyer_id' => null]);
            $returnTask->refresh();


            $currentStatusName = ReturnTask::getStatusName($returnTask->status);
            $canBeChanged = (new ReturnTaskStatusService())->canChangeStatus($returnTask, ReturnTask::STATUS_TICKET);
            $this->assertFalse($canBeChanged, "from {$currentStatusName} to Ticket");
        }
    }
}
