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
 * Class PaymentReceipt
 *
 * @package App\Http\Rules
 */
class PaymentReceipt implements ValidationCodeRule
{
    private mixed $buyerId;

    public function __construct(mixed $buyerId)
    {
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
        /** @var User $user */
        $user = User::query()->where('id', (int)$this->buyerId)->where('role_id', User::ROLE_BUYER)->first();
        /** @var Receipt $receipt */
        $receipt = Receipt::query()->where('id', (int)$value)->first();
        if (($user && $receipt) && ($user->id != $receipt->buyer_id)) {
            return false;
        }
        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.different_payment_buyer');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.exists';
    }
}
