<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Payment\Payment;

/**
 * Class CanChangeVoidPayment
 *
 * @package App\Http\Rules
 */
class CanChangeVoidPayment implements ValidationCodeRule
{
    private $item;
    
    public function __construct(mixed $item)
    {
        $this->item = $item;
    }
    
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if ($this->item && $this->item->status == Payment::STATUS_VOID) {
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.cant_change_void_payment');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.cant_change_void_payment';
    }
}
