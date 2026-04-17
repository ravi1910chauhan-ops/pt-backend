<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Payment\Payment;

/**
 * Class CanExportPaymentBulk
 *
 * @package App\Http\Rules
 */
class CanExportPaymentBulk implements ValidationCodeRule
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
            return false;
        }
        $type = null;
        $models = Payment::whereIn('id', $value)->get();
        foreach ($models as $model) {
            if ($type && $type != $model->type) {
                return false;
            }
            $type = $model->type;
        }
        
        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.can_export_payment_bulk');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.can_export_payment_bulk';
    }
}
