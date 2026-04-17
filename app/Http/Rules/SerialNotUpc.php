<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Item\Item;
use App\Validators\ErrorList;

/**
 * Class SerialNotUpc
 *
 * @package App\Http\Rules
 */
class SerialNotUpc implements ValidationCodeRule
{
    private mixed $value;
    
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $this->value = $value;
        if (Item::query()->where('upc', $value)->first()) {
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return ErrorList::createErrorMessage(
            ErrorList::EXIST_INVALID,
            ['value' => $this->value],
            'upc'
        );
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.exists';
    }
}
