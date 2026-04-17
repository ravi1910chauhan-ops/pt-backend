<?php

namespace App\Validators;

trait PhoneNumberValidator
{
    /**
     * Validate that an attribute passes a regular expression check.
     *
     * @param mixed $value
     *
     * @return bool
     */
    public function validatePhoneNumberMask($attribute, $value, $parameters): bool //NOSONAR
    {
        if (!is_string($value) && !is_numeric($value)) {
            return false;
        }

        $pattern = (bool)Config('app.enableAnyPhoneNumber') ? Validator::PHONE_ANY_NUMBER_PATTERN:
                Validator::PHONE_NUMBER_PATTERN;
        // Check format +1XXXXXXXXXX
        return preg_match($pattern, $value) > 0;
    }
}
