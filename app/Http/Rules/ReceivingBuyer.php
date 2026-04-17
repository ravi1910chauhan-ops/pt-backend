<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Auth\User;
use App\Models\Receipt\Receipt;

/**
 * Class ReceivingBuyer
 *
 * @package App\Http\Rules
 */
class ReceivingBuyer implements ValidationCodeRule
{
    private int $receiptType;
    private bool $wholesaleError;
    private bool $notExists;

    /**
     * @param int $receiptType
     */
    public function __construct(int $receiptType = 0)
    {
        $this->receiptType = $receiptType;
        $this->wholesaleError = false;
        $this->notExists = false;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        /** @var User $buyer */
        $buyer = User::query()->where('id', $value)->where('role_id', User::ROLE_BUYER)->first();
        if (!$buyer) {
            $this->notExists = true;
            return false;
        }

        if ($this->receiptType == Receipt::RECEIPT_TYPE_ORDER && !$buyer->isWholesale()) {
            $this->wholesaleError = true;
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        if ($this->notExists) {
            return __('validation.exists', ['attribute' => 'Buyer']);
        }

        if ($this->wholesaleError) {
            return __('validation.wholesale_receipt_error');
        }
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.exists';
    }
}
