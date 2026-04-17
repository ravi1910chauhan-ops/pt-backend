<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\TrackingNumber;

use App\Models\TrackingNumber\TrackingNumber;
use App\Services\TrackingMore\TrackingMore;

/**
 * Class CheckTrackingNumberService
 * @package App\Services\TrackingNumber
 */
class CheckTrackingNumberService
{
    /**
     * @param TrackingNumber $trackingNumber
     * @param TrackingMore $trackingMore
     * @return bool
     */
    public static function checkNumber(TrackingNumber $trackingNumber, TrackingMore $trackingMore): bool
    {
        try {
            return $trackingMore->checkNumber($trackingNumber);
        } catch (\Exception $ex) {
            return false;
        }
    }
}
