<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Item\Item;
use App\Models\ReturnTask\ReturnTask;
use App\Models\ReturnTask\ReturnTaskItem;
use Illuminate\Support\Arr;

/**
 * Class ReturnTaskItemType
 *
 * @package App\Http\Rules
 */
class ReturnTaskItemType implements ValidationCodeRule
{
    private int $itemType;
    /**
     * @var ReturnTask|null
     */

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
            /** @var Item $itemModel */
            $itemModel = Item::query()->where('id', Arr::get($item, 'itemId'))->first();
            if (!$itemModel) {
                continue;
            }

            if (in_array(Arr::get($item, 'type'), [ReturnTaskItem::TYPE_DAMAGE, ReturnTaskItem::TYPE_BUYER_REQUEST])
                && $itemModel->status == Item::STATUS_DISABLED) {
                $this->itemType = Arr::get($item, 'type');
                return false;
            }

            if (Arr::get($item, 'type') == ReturnTaskItem::TYPE_INACTIVE
                && $itemModel->status == Item::STATUS_ENABLED) {
                $this->itemType = Arr::get($item, 'type');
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
        if ($this->itemType == ReturnTaskItem::TYPE_DAMAGE || $this->itemType == ReturnTaskItem::TYPE_BUYER_REQUEST) {
            return __('validation.item_inactive');
        }

        return __('validation.item_active');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.exists';
    }
}
