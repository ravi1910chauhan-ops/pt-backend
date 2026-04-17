<?php
/**
 * Copyright © 2020 GBKSOFT. Web and Mobile Software Development.
 * See LICENSE.txt for license details.
 */
declare(strict_types=1);

namespace App\Services\Warehouse;

use App\Models\Warehouse\Warehouse;

/**
 * Class EnableWarehouseService
 * @package App\Services\Warehouse
 */
class EnableWarehouseService
{
    /**
     * @param Warehouse $warehouse
     * @param bool $data
     * @return bool
     */
    public function enable(Warehouse $warehouse, bool $data): bool
    {
        $warehouse->status = $data === false
            ? Warehouse::STATUS_DISABLED : Warehouse::STATUS_ENABLED;
        $warehouse->save();
        return true;
    }
}
