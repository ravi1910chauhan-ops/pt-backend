<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Auth\User;
use Illuminate\Support\Facades\DB;

/**
 * Class EmailUnique
 *
 * @package App\Http\Rules
 */
class EmailUnique implements ValidationCodeRule
{
    private ?int $userId;

    /**
     * EmailUnique constructor.
     * @param User|null $user
     */
    public function __construct(User $user = null)
    {
        $this->userId = $user ? $user->id : null;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $result = DB::table('users')
            ->where('email', '=', $value)
            ->where('id', '!=', $this->userId ?? 0)->first();

        return !$result;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.email_is_already_taken');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.email_is_already_taken';
    }
}
