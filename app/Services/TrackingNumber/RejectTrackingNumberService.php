<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\TrackingNumber;

use App\Models\TrackingNumber\TrackingNumber;

/**
 * Class RejectTrackingNumberService
 * @package App\Services\Item
 */
class RejectTrackingNumberService
{
    /**
     * @param Item $item
     * @param bool $data
     * @return bool
     */
    public function reject(TrackingNumber $model, bool $data): bool
    {
        $model->rejected = $data === false
            ? TrackingNumber::IS_NOT_REJECTED : TrackingNumber::IS_REJECTED;
        return $model->save();
    }
}
