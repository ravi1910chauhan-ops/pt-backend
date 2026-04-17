<?php

namespace App\Services\Sellercloud;

use App\Models\Synchronize\SynchronizeLog;

class SyncStatus
{
    public const SYNC_REQUIRED = 0;
    public const SUCCEED = 1;
    public const WARNING = 2;
    public const ERROR = 3;

    public static function getStatusByLog(SynchronizeLog $entityLog)
    {
        if (!empty($entityLog)) {
            if (!empty($entityLog->infoData['errors'])) {
                return self::ERROR;
            }
            if (!empty($entityLog->infoData['warnings'])) {
                return self::WARNING;
            }
        }
        return self::SUCCEED;
    }
}
