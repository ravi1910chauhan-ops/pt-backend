<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\TrackingNumber;

use App\Models\TrackingNumber\TrackingNumber;

/**
 * Class TrackingNumberService
 * @package App\Services\TrackingNumber
 */
class TrackingNumberService
{
    /**
     * Checks error flag of tracking number.
     * Tracking number is considered to have error if its buyer is not the same as receipt buyer
     */
    public function hasErrors(TrackingNumber $trackingNumber): bool
    {
        return $trackingNumber->buyer_id
            && $trackingNumber->receipt_id
            && $trackingNumber->buyer_id != $trackingNumber->receipt->buyer_id;
    }
}
