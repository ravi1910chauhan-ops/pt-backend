<?php

namespace App\ModelFilters;

use App\Models\Warehouse\Warehouse;

/**
 * Class WarehouseFilter
 *
 * @package App\ModelFilters
 */
class WarehouseFilter extends BaseFilter
{
    /**
     * @param string $search
     */
    public function search(string $search)
    {
        $this->where('warehouse_id', 'like', '%' . $search . '%');
    }

    public function onlyEnabled(bool $enabled)
    {
        if ($enabled) {
            $this->where('status', Warehouse::STATUS_ENABLED);
        } else {
            $this->where('status', Warehouse::STATUS_DISABLED);
        }
    }
    
    /**
     * @param bool $value
     */
    public function hasDefault(bool $value)
    {
        $this->where('default', $value);
    }
    
    /**
     * @param bool $value
     */
    public function hasWholesale(bool $value)
    {
        $this->where('wholesale', $value);
    }
    
    /**
     * @param bool $value
     */
    public function hasDefaultWholesale(bool $value)
    {
        $this->where('default_wholesale', $value);
    }
    
    /**
     * @param string $createdDate
     */
    public function createdDate(string $createdDate)
    {
        $dates = explode(',', $createdDate);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('warehouses.created_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('warehouses.created_at', [$from, $to]);
        }
    }
}
