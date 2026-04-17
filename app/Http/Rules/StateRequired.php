<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Auth\User;
use App\Models\Payment\Payment;
use App\Models\Profile\UserProfile;

/**
 * Class StateRequired
 *
 * @package App\Http\Rules
 */
class StateRequired implements ValidationCodeRule
{
    private int $authId;
    private int $userId;
    private int $paymentType;

    public function __construct(int $authId, int $userId, int $paymentType)
    {
        $this->authId = $authId;
        $this->userId = $userId;
        $this->paymentType = $paymentType;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if ($this->userId) {
            /** @var User $user */
            $user = User::query()->where('id', $this->userId)->first();
        } else {
            /** @var User $user */
            $user = User::query()->where('id', $this->authId)->first();
        }

        if ($user && empty($value) && $this->paymentType == Payment::TYPE_CHECK &&
            ($user->profile->country == UserProfile::COUNTRY_USA || !empty($this->profile->state))) {
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.required');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.required';
    }
}
