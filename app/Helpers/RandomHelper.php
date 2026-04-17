<?php

namespace App\Helpers;

use App\Models\Serial\Serial;
use App\Models\TrackingNumber\TrackingNumber;

class RandomHelper
{
    /**
     * @param int $requiredSerialLength
     * @return string
     */
    public static function generateSerial(int $requiredSerialLength = 0): string
    {
        $serial = substr(
            str_shuffle(ConstantHelper::TEST_SERIAL_STRING),
            0,
            $requiredSerialLength > 0 ? $requiredSerialLength : null
        );

        if (Serial::query()->where('serial', $serial)->count() > 0) {
            return self::generateSerial($requiredSerialLength);
        }

        return $serial;
    }

    /**
     * @param int $length
     * @return string
     */
    public static function generateTracking(int $length = 0): string
    {
        $tracking = substr(str_shuffle(ConstantHelper::TEST_SERIAL_STRING), 0, $length);

        if (TrackingNumber::query()->where('tracking_number', $tracking)->count() > 0) {
            return self::generateTracking($tracking);
        }

        return $tracking;
    }
}
