<?php

namespace App\Validators;

use Illuminate\Support\Str;
use Illuminate\Validation\Validator as BaseValidator;

class Validator extends BaseValidator
{
    use PhoneNumberValidator,
        PasswordValidator,
        CustomExistsValidator,
        StateExistsValidator,
        CountryExistsValidator,
        EmailExistsValidator;

    public const PHONE_NUMBER_PATTERN = '/^\+1[\d]{10}$/';
    public const PHONE_ANY_NUMBER_PATTERN = '/^\+[\d]{10,16}$/';

    public function getCode($attribute, $rule)
    {
        if (class_exists($rule)) {
            $interfaces = class_implements($rule);
            if (!empty($interfaces) && in_array('App\Http\Rules\ValidationCodeRule', $interfaces)) {
                return $this->getCodeByMessageKey($rule::getValidationErrorKey());
            }
        }

        $lowerRule = Str::snake($rule);
        $key = "validation.{$lowerRule}";
        if (in_array($rule, $this->sizeRules)) {
            $type = $this->getAttributeType($attribute);
            $key .= ".{$type}";
        }

        return $this->getCodeByMessageKey($key);
    }

    private function getCodeByMessageKey(string $messageKey)
    {
        return ErrorList::VALIDATOR_ERRORS[$messageKey] ?? 0;
    }
}
