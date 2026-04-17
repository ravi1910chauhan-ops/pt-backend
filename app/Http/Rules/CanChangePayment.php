<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Payment\Payment;

/**
 * Class CanChangePayment
 *
 * @package App\Http\Rules
 */
class CanChangePayment implements ValidationCodeRule
{
    private $data;
    private $item;

    public function __construct(array $data, mixed $item)
    {
        $this->data = $data;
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
        if ($this->item && $this->item->status == Payment::STATUS_SENT && isset($this->data['status']) &&
            $this->data['status'] == Payment::STATUS_VOID) {
            return true;
        }
        if ($this->item && $this->item->status == Payment::STATUS_SENT &&
                count($this->data) > 0) {
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.can_change_payment');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.can_change_payment';
    }
}
