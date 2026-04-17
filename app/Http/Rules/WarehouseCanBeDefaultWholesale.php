<?php

/**
 * Copyright © 2021 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Http\Rules;

use App\Models\Warehouse\Warehouse;

/**
 * Class WarehouseCanBeDefaultWholesale
 *
 * @package App\Http\Rules
 */
class WarehouseCanBeDefaultWholesale implements ValidationCodeRule
{

    private mixed $warehouse;

    /**
     * @param Warehouse|null $warehouse
     */
    public function __construct(?Warehouse $warehouse)
    {
        $this->warehouse = $warehouse ?? null;
    }

    /**
     * @param $attribute
     * @param $value
     *
     * @return bool
     */
    public function passes($attribute, $value): bool
    {
        $defaultCount = Warehouse::query()
            ->where('default_wholesale', true)
            ->where('id', '!=', $this->warehouse?->id)
            ->count();

        if ($value && $defaultCount > 0) {
            return false;
        }

        return true;
    }

    /**
     * @return string
     */
    public function message(): string
    {
        return __('validation.warehouse_can_be_default');
    }

    /**
     * @inheritDoc
     */
    public static function getValidationErrorKey(): string
    {
        return 'validation.warehouse_can_be_default';
    }
}
