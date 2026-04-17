<?php
declare(strict_types=1);

namespace App\Services\ReturnTask;

use App\Models\ReturnTask\ReturnTask;

/**
 * Class ReturnTaskStatusService
 */
class ReturnTaskStatusService
{
    /**
     * See https://w3tls.net/aq7NIGe3d264730fd3f65e6ff7be992ee06246.png
     * https://teamjiragbk.atlassian.net/browse/BT-6603
     */
    public function canChangeStatus(ReturnTask $returnTask, int $newStatus): bool
    {
        $currentStatus = intval($returnTask->status);

        if ($currentStatus == $newStatus) {
            return true;
        }

        $allowedList = match ($currentStatus) {
            ReturnTask::STATUS_READY => [
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_LABEL,
                ReturnTask::STATUS_DISCARD,
                ReturnTask::STATUS_VOID,
                ReturnTask::STATUS_ADD,
            ],
            ReturnTask::STATUS_HOLD => [
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_LABEL,
                ReturnTask::STATUS_SENT,
                ReturnTask::STATUS_DISCARD,
                ReturnTask::STATUS_VOID,
                ReturnTask::STATUS_ADD,
            ],
            ReturnTask::STATUS_TICKET => [
                ReturnTask::STATUS_LABEL,
                ReturnTask::STATUS_SENT,
                ReturnTask::STATUS_DISCARD,
                ReturnTask::STATUS_VOID,
                ReturnTask::STATUS_ADD,
            ],
            ReturnTask::STATUS_LABEL => [
                ReturnTask::STATUS_HOLD,
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_SENT,
                ReturnTask::STATUS_DISCARD,
                ReturnTask::STATUS_VOID,
                ReturnTask::STATUS_ADD,
            ],
            ReturnTask::STATUS_SENT => [
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_LABEL,
            ],
            ReturnTask::STATUS_DISCARD => [
                ReturnTask::STATUS_READY,
                ReturnTask::STATUS_HOLD,
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_LABEL,
                ReturnTask::STATUS_ADD,
            ],
            ReturnTask::STATUS_VOID => [
                ReturnTask::STATUS_READY,
                ReturnTask::STATUS_HOLD,
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_LABEL,
                ReturnTask::STATUS_DISCARD,
                ReturnTask::STATUS_ADD,
            ],
            ReturnTask::STATUS_ADD => [
                ReturnTask::STATUS_READY,
                ReturnTask::STATUS_HOLD,
                ReturnTask::STATUS_TICKET,
                ReturnTask::STATUS_LABEL,
                ReturnTask::STATUS_DISCARD,
            ],
        };

        $canBeChanged = false;
        if (in_array($newStatus, $allowedList)) {
            $canBeChanged = true;
        }

        // See https://w3tls.net/aq7NIGe5216eb3c9ba607870e552ccbfe09a96.png
        if ($newStatus == ReturnTask::STATUS_TICKET && !$returnTask->receipt->buyer) {
            $canBeChanged = false;
        }
        return $canBeChanged;
    }
}
