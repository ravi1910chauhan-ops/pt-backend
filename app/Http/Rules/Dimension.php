<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Validators\Validator;

/**
 * Class Dimension
 *
 * @package App\Http\Rules
 */
class Dimension implements ValidationCodeRule
{
    public const MAX_VALUE = 99.99;

    private bool $isGreater = false;

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $chars = explode(' - ', (string)$value);
        if (count($chars) !== 3) {
            $chars = explode('-', (string)$value);
        }
        if (count($chars) !== 3) {
            return false;
        }
        
        $d1 = round(floatval($chars[0]), 2);
        $d2 = round(floatval($chars[1]), 2);
        $d3 = round(floatval($chars[2]), 2);
        if ((string)$d1 !== str_replace('.0', '', $chars[0]) ||
            (string)$d2 !== str_replace('.0', '', $chars[1]) ||
            (string)$d3 !== str_replace('.0', '', $chars[2])) {
            if ((string)$d1 !== str_replace('.00', '', $chars[0]) ||
                (string)$d2 !== str_replace('.00', '', $chars[1]) ||
                (string)$d3 !== str_replace('.00', '', $chars[2])) {
                return false;
            }
        }

        if ($d1 > self::MAX_VALUE || $d2 > self::MAX_VALUE || $d3 > self::MAX_VALUE) {
            $this->isGreater = true;
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        if ($this->isGreater) {
            return __('validation.dimension_too_big');
        }
        return __('validation.valid_dimension');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.valid_dimension';
    }
}
