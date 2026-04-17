<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Auth\User;

/**
 * Class UserCanBeDeleted
 *
 * @package App\Http\Rules
 */
class UserCanBeDeleted implements ValidationCodeRule
{
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $user = User::where('id', '=', $value)->first();
        
        if (!$user) {
            return false;
        }
        
        if ($user->isBuyer()) {
            return $user->checkBuyerCanBeDeleted($user);
        }
        
        if ($user->isAdmin()) {
            return $user->checkAdminCanBeDeleted($user);
        }
        
        if ($user->isManager()) {
            return $user->checkManagerCanBeDeleted($user);
        }
        
        if ($user->isReciver()) {
            return $user->checkReciverCanBeDeleted($user);
        }

        if ($user->isWholesale()) {
            return $user->checkWholesaleCanBeDeleted($user);
        }
        
        return false;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.user_can_be_deleted');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.user_can_be_deleted';
    }
}
