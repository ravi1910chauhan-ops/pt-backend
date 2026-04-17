<?php

/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Warehouse;

use App\Models\Warehouse\Warehouse;

/**
 * Class UpdateWarehouseService
 * @package App\Services\Warehouse
 */
class UpdateWarehouseService
{
    /**
     * @param Warehouse $warehouse
     * @param array $data
     * @return Warehouse
     */
    public function update(Warehouse $warehouse, array $data): Warehouse
    {
        $warehouse->update(
            [
                'warehouse_id' => $data['warehouseId'],
                'wholesale' => $data['wholesale'] ?? false,
                'address' => $data['address'],
                'address2' => $data['address2'] ?? null,
                'apt' => $data['apt'] ?? null,
                'city' => $data['city'],
                'state' => $data['state'],
                'country' => $data['country'],
                'zip' => $data['zip'],
                'default' => $data['default'] ?? false,
                'private' => $data['private'] ?? false,
                'virtual' => $data['virtual'] ?? false,
                'default_wholesale' => $data['defaultWholesale'] ?? false,
            ]
        );
        return $warehouse;
    }
}
