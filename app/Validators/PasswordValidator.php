<?php

namespace App\Validators;

trait PasswordValidator
{

    /**
     * Validate that an attribute passes a regular expression check.
     *
     * @param mixed $value
     *
     * @return bool
     */
    public function validatePassword($attribute, $value, $parameters): bool //NOSONAR
    {
        if (!is_string($value) && !is_numeric($value)) {
            return false;
        }

        // should contains at least 8 symbols 1 upper case 1 special character
        return preg_match('/(?=.*[.!@#$%^&()}{[\]:|=\/;<>,.?~_+-])'.
            '(?=.*[A-Z])[0-9a-zA-Z*.!@#$%^&(){}[\]:;<>,.?~_+-=|\/|]{8,255}/', $value) > 0;
    }
}
