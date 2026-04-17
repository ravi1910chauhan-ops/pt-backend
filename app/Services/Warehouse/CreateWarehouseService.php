<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Warehouse;

use App\Exceptions\GeneralException;
use App\Models\Warehouse\Warehouse;

/**
 * Class CreateWarehouseService
 * @package App\Services\Warehouse
 */
class CreateWarehouseService
{
    public function create($data): Warehouse
    {
        $warehouse = Warehouse::query()->create(
            [
                'warehouse_id' => $data['warehouseId'],
                'wholesale' => $data['wholesale'] ?? false,
                'address' => $data['address'],
                'apt' => $data['apt'] ?? null,
                'city' => $data['city'],
                'state' => $data['state'],
                'country' => $data['country'],
                'zip' => $data['zip'],
                'status' => Warehouse::STATUS_DISABLED
            ]
        );
        if (!$warehouse) {
            throw new GeneralException(__('exceptions.backend.access.warehouses.create_error'));
        }
        return $warehouse;
    }
}
