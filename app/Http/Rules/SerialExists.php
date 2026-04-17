<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Receipt\Receipt;
use App\Models\Serial\Serial;

/**
 * Class SerialExists
 *
 * @package App\Http\Rules
 */
class SerialExists implements ValidationCodeRule
{
    private ?Receipt $receipt;

    /**
     * @param Receipt|null $receipt
     */
    public function __construct(?Receipt $receipt = null)
    {
        /** @var Receipt $receipt */
        $this->receipt = $receipt;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (Serial::query()->whereIn('id', $value)->where(function ($q) {
            $q->where('is_used', 0)->orWhere('receipt_id', $this->receipt->id);
        })->count() == count((array)$value)) {
            return true;
        }

        return false;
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
