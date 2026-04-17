<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\TrackingNumber\TrackingNumber;

/**
 * Class ReceiptTracking
 *
 * @package App\Http\Rules
 */
class ReceiptTracking implements ValidationCodeRule
{
    private bool $notFound = false;
    private bool $alreadyUsed = false;
    private bool $rejected = false;
    private int|null $receiptId;
    private bool $isReceiving;

    public function __construct(int|null $receiptId, bool|null $isReceiving)
    {
        $this->receiptId = $receiptId;
        $this->isReceiving = $isReceiving;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $trackingNumbers = TrackingNumber::byIds($value)->get();

        if (count($trackingNumbers) < count($value)) {
            $this->notFound = true;
            return false;
        }

        if (!$this->isReceiving &&
            count(collect($trackingNumbers)->pluck('buyer_id')->filter()->unique()->toArray()) > 1) {
            return false;
        }

        foreach ($trackingNumbers as $trackingNumber) {
            if ($trackingNumber->receipt_id && $trackingNumber->receipt_id == $this->receiptId) {
                continue;
            }

            if ($trackingNumber->received || $trackingNumber->receipt_id) {
                $this->alreadyUsed = true;
                return false;
            }

            if ($trackingNumber->rejected) {
                $this->rejected = true;
                return false;
            }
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

        if ($this->alreadyUsed) {
            return __('validation.tracking_already_used');
        }

        if ($this->rejected) {
            return __('validation.tracking_rejected');
        }

        return __('validation.different_buyers');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.receipt_tracking_error';
    }
}
