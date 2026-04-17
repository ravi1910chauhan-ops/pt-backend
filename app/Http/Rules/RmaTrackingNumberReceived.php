<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use Illuminate\Support\Facades\DB;

/**
 * Class RmaTrackingNumberReceived
 *
 * @package App\Http\Rules
 */
class RmaTrackingNumberReceived implements ValidationCodeRule
{
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (DB::table('rma_tracking_numbers')
            ->where('tracking_number', '=', $value)
            ->where('return_task_id', '!=', null)->first()) {
            return false;
        }
        
        if (DB::table('tracking_numbers')
            ->where('tracking_number', '=', $value)
            ->where('receipt_id', '!=', null)->first()) {
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.rma_tn_received');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.rma_tn_received';
    }
}
