<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\TrackingNumber\TrackingNumber;

/**
 * Class ReceivingTrackingNumberExists
 *
 * @package App\Http\Rules
 */
class ReceivingTrackingNumberExists implements ValidationCodeRule
{
    private bool $notFound = false;

    private bool $notTheSameBuyer = false;

    private int $buyerId;

    /**
     * @param int $buyerId
     */
    public function __construct(
        int $buyerId
    ) {
        $this->buyerId = $buyerId;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (!is_array($value)) {
            $value = explode(' ', $value);
        }
        $trackingNumbers = TrackingNumber::byTrackingNumbersAndReceived($value, false)->where('rejected', 0)->get();

        if (count($trackingNumbers) < count($value)) {
            $this->notFound = true;
            return false;
        }

        if (count(collect($trackingNumbers)->pluck('created_by')->unique()->toArray()) > 1) {
            return false;
        }

        $createdBytrackingNumbers =
            TrackingNumber::byTrackingNumbersAndReceivedBuyer($value, $this->buyerId, false)->get();

        if (count($createdBytrackingNumbers) < count($value)) {
            $this->notTheSameBuyer = true;
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        if ($this->notFound) {
            return __('validation.tracking_not_found');
        }

        if ($this->notTheSameBuyer) {
            return __('validation.different_buyers');
        }
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.receipt_tracking_error';
    }
}
