<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Item\Item;

/**
 * Class ReceiptItemId
 *
 * @package App\Http\Rules
 */
class ReceiptItemId implements ValidationCodeRule
{
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        /** @var Item $item */
        $user = auth()->user();
        $item = Item::query()->where('id', $value)->first();
        if ($item && (($item->status == Item::STATUS_ENABLED || $item->created_in_receipt) ||
            ($user && $item->status == Item::STATUS_DISABLED && ($user->isAdmin() || $user->isManager())))) {
            return true;
        }

        return false;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.exists', ['attribute' => 'Item ID']);
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.exists';
    }
}
