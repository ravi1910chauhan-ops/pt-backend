<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Payment\Payment;

/**
 * Class CanChangePaymentStatus
 *
 * @package App\Http\Rules
 */
class CanChangePaymentStatus implements ValidationCodeRule
{
    public const MIN_AMOUNT = 25;

    private $status;
    private $item;
    private $checkMinAmount;

    /**
     * @param mixed $status
     * @param mixed $item
     */
    public function __construct(mixed $status, mixed $item = null, mixed $checkMinAmount = null)
    {
        $this->status = $status;
        $this->item = $item;
        $this->checkMinAmount = $checkMinAmount;
    }

    /**
     * @param mixed $models
     * @return bool
     */
    public function validateItems(mixed $models): bool
    {
        foreach ($models as $model) {
            if ($model && (!$this->checkRequestedStatus($model) ||
                    !$this->checkProcessingStatus($model) ||
                    !$this->checkHoldStatus($model) ||
                    !$this->checkSentStatus($model) ||
                    !$this->checkVoidStatus($model)
            )) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param Payment $model
     * @return bool
     */
    private function checkRequestedStatus(Payment $model): bool
    {
        if ($model->status == Payment::STATUS_REQUESTED &&
            !in_array(
                $this->status,
                [Payment::STATUS_REQUESTED, Payment::STATUS_PROCESSING, Payment::STATUS_HOLD, Payment::STATUS_VOID]
            )
        ) {
            return false;
        }

        return true;
    }

    /**
     * @param Payment $model
     * @return bool
     */
    private function checkProcessingStatus(Payment $model): bool
    {
        if ($model->status == Payment::STATUS_PROCESSING &&
            !in_array(
                $this->status,
                [Payment::STATUS_REQUESTED, Payment::STATUS_PROCESSING,
                    Payment::STATUS_HOLD, Payment::STATUS_VOID, Payment::STATUS_SENT]
            )
        ) {
            return false;
        }

        return true;
    }

    /**
     * @param Payment $model
     * @return bool
     */
    private function checkHoldStatus(Payment $model): bool
    {
        if ($model->status == Payment::STATUS_HOLD &&
            !in_array(
                $this->status,
                [Payment::STATUS_HOLD, Payment::STATUS_PROCESSING, Payment::STATUS_VOID, Payment::STATUS_SENT]
            )
        ) {
            return false;
        }

        return true;
    }

    /**
     * @param Payment $model
     * @return bool
     */
    private function checkSentStatus(Payment $model): bool
    {
        if ($model->status == Payment::STATUS_SENT &&
            !in_array($this->status, [Payment::STATUS_SENT, Payment::STATUS_VOID])) {
            return false;
        }

        if (in_array($this->status, [Payment::STATUS_PROCESSING, Payment::STATUS_SENT])
            && $this->checkMinAmount === true && $model->amount < self::MIN_AMOUNT) {
            return false;
        }

        return true;
    }

    /**
     * @param Payment $model
     * @return bool
     */
    private function checkVoidStatus(Payment $model): bool
    {
        if ($model->status == Payment::STATUS_VOID && $this->status != Payment::STATUS_VOID) {
            return false;
        }

        return true;
    }

    /**
     * @param $attribute
     * @param $value
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (!$this->item) {
            $models = is_array($value) ? Payment::whereIn('id', $value)->get() :
                Payment::where('id', $value)->get();
        } else {
            $models = [$this->item];
        }

        if ($this->validateItems($models) !== true) {
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.can_change_payment_status');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.can_change_payment_status';
    }
}
