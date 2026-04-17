<?php

namespace App\Validators;

use App\Models\Auth\User;

trait EmailExistsValidator
{

    /**
     * @param mixed $value
     *
     * @return bool
     */
    public function validateEmailExists($attribute, $value, $parameters): bool //NOSONAR
    {
        $user = User::query()->where('email', $value)->first();

        if (!$user) {
            return false;
        }

        return true;
    }
}
