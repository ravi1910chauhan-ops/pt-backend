<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

/**
 * Class MinMaxZeroNumber
 *
 * @package App\Http\Rules
 */
class MinMaxZeroNumber implements ValidationCodeRule
{
    public const MIN_VALUE = 'min';
    public const MAX_VALUE = 'max';

    private static $error;
    private $minValue;
    private $maxValue;

    /**
     * @var bool Allow 0 value to pass validator or not
     */
    private bool $allowEmpty;


    /**
     * @SuppressWarnings(PHPMD.BooleanArgumentFlag)
     */
    public function __construct(float $minValue, float $maxValue, bool $allowEmpty = true)
    {
        $this->minValue = $minValue;
        $this->maxValue = $maxValue;
        $this->allowEmpty = $allowEmpty;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        // NOTE: I do not know why $value === 0 is allowed to pass this validator
        // so I added allowEmpty property to disable this behaviour
        if ($this->allowEmpty && ($value === 0 || is_string($value))) {
            return true;
        }

        if ($value < $this->minValue) {
            self::$error = self::MIN_VALUE;
            return false;
        }
        if ($value > $this->maxValue) {
            self::$error = self::MAX_VALUE;
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return self::$error === self::MIN_VALUE ?
            __('validation.min_max_integer_min', ['value' => $this->minValue]) :
            __('validation.min_max_integer_max', ['value' => $this->maxValue]);
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return self::$error === self::MIN_VALUE ?
            'validation.min_max_integer_min' :
            'validation.min_max_integer_max';
    }
}
