<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Item\Item;
use App\Models\ReturnTask\ReturnTaskItemSerial;
use Illuminate\Support\Arr;

/**
 * Class ReturnTaskItemType
 *
 * @package App\Http\Rules
 */
class ReturnTaskSerial implements ValidationCodeRule
{
    private int $reason = 0;
    private string $itemSku = '';
    private int $requiredLength = 0;

    private const REASON_SERIAL_WRONG_LENGTH = 2;

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $serialIds = collect($value)->pluck('serials')->flatten(1)->filter()->toArray();
        if (count($serialIds) != count(array_unique($serialIds))) {
            return false;
        }

        if (!is_array($value)) {
            return true;
        }

        foreach ($value as $item) {
            /** @var Item $itemModel */
            $itemModel = Item::query()->where('id', Arr::get($item, 'itemId'))->first();
            $serials = Arr::get($item, 'serials');

            if (!$itemModel || !is_array($serials)) {
                continue;
            }

            $this->itemSku = $itemModel->sku;
            foreach ($serials as $serial) {
                /** @var ReturnTaskItemSerial $serialModel */
                $serialModel = ReturnTaskItemSerial::query()->where('id', $serial)->first();
                if ($itemModel->required_serial_length
                    && mb_strlen($serialModel->serial) != $itemModel->required_serial_length) {
                    $this->reason = self::REASON_SERIAL_WRONG_LENGTH;
                    $this->requiredLength = (int)$itemModel->required_serial_length;
                    return false;
                }
            }
        }
        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        if ($this->reason == self::REASON_SERIAL_WRONG_LENGTH) {
            return __('validation.serial_length_error', ['size' => $this->requiredLength]);
        }

        return __('validation.unique', ['attribute' => 'Serial']);
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.exists';
    }
}
