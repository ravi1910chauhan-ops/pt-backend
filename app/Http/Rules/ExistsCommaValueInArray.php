<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

/**
 * Class ReceivingSkuUpcExists
 *
 * @package App\Http\Rules
 */
class ExistsCommaValueInArray implements ValidationCodeRule
{


    private $allowedValues;

    public function __construct(array $allowedValues)
    {
        $this->allowedValues = $allowedValues;
    }
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (!empty($value)) {
            return  !array_diff(explode(',', $value), $this->allowedValues);
        }

        return true;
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
