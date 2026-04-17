<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Auth\User;
use App\Models\Warehouse\Warehouse;
use Illuminate\Support\Facades\DB;

/**
 * Class WarehouseIdUnique
 *
 * @package App\Http\Rules
 */
class WarehouseUnique implements ValidationCodeRule
{
    private ?int $warehouseId;

    /**
     * WarehouseUnique constructor.
     * @param User|null $user
     */
    public function __construct(Warehouse $warehouse = null)
    {
        $this->warehouseId = $warehouse ? $warehouse->id : null;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $result = DB::table('warehouses')
            ->where('warehouse_id', '=', $value)
            ->where('id', '!=', $this->warehouseId ?? 0)->first();

        return !$result;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.warehouse_unique');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.warehouse_unique';
    }
}
