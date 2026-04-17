<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Serial\Serial;

/**
 * Class Dimension
 *
 * @package App\Http\Rules
 */
class ReceiptSerial implements ValidationCodeRule
{
    private string $sku = '';

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        foreach ($value as $serial) {
            /** @var Serial $serialModel */
            $serialModel = Serial::query()->where('id', $serial)->first();
            if ($serialModel->item && $serialModel->item->serial_required) {
                $this->sku = $serialModel->item ? $serialModel->item->sku : '';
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
        return __('validation.serial_receipt', ['sku' => strtoupper($this->sku)]);
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.serial_receipt';
    }
}
