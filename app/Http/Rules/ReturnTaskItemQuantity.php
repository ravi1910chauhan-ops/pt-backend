<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\ReturnTask\ReturnTaskItem;
use Illuminate\Support\Arr;

/**
 * Class ReturnTaskItemQuantity
 *
 * @package App\Http\Rules
 */
class ReturnTaskItemQuantity implements ValidationCodeRule
{
    private int $min;

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (!is_array($value)) {
            return true;
        }

        foreach ($value as $item) {
            $type = Arr::get($item, 'type');
            $quantity = Arr::get($item, 'quantity');
            if (!$type) {
                continue;
            }

            if ($type == ReturnTaskItem::TYPE_EMPTY && $quantity < 0) {
                $this->min = 0;
                return false;
            }

            if ($type != ReturnTaskItem::TYPE_EMPTY && $quantity < 1) {
                $this->min = 1;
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
        return __('validation.min.numeric', ['min' => $this->min, 'attribute' => 'Quantity']);
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.min.numeric';
    }
}
