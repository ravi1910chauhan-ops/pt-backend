<?php
/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use Illuminate\Support\Facades\DB;

/**
 * Class WarehouseCanBeDeleted
 *
 * @package App\Http\Rules
 */
class WarehouseCanBeDeleted implements ValidationCodeRule
{
    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $result = DB::table('inventory_adjustments')->where('warehouse_id', '=', $value)->first();

        return !$result;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.warehouse_can_be_deleted');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.warehouse_can_be_deleted';
    }
}
