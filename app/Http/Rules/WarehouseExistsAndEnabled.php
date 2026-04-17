<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Warehouse\Warehouse;
use Illuminate\Support\Facades\DB;

/**
 * Class WarehouseExistsAndEnabled
 *
 * @package App\Http\Rules
 */
class WarehouseExistsAndEnabled implements ValidationCodeRule
{
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        if (DB::table('warehouses')
            ->where('id', '=', $value)
            ->where('status', '!=', Warehouse::STATUS_DISABLED)->first()) {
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
