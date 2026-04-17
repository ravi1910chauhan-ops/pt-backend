<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Auth\User;

/**
 * Class CreditChargeBuyer
 *
 * @package App\Http\Rules
 */
class WholesaleBuyer implements ValidationCodeRule
{
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        /** @var User $user */
        $user = User::query()->where('id', $value)->where('role_id', User::ROLE_BUYER)->first();
        if ($user && $user->isWholesale()) {
            return true;
        }
        return false;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.exists');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.exists';
    }
}
