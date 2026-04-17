<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Image\Image;

/**
 * Class ImageExists
 *
 * @package App\Http\Rules
 */
class ImageExists implements ValidationCodeRule
{
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (!is_array($value)) {
            $value = [$value];
        }

        foreach ($value as $imageId) {
            if (!Image::where('id', $imageId)->whereNull('parent_id')->first()) {
                return false;
            }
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
