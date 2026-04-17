<?php

namespace App\ModelFilters;

use App\Models\Synchronize\SynchronizeLog;

/**
 * Class SynchronizeLogFilter
 *
 * @package App\ModelFilters
 */
class SynchronizeLogFilter extends BaseFilter
{
    /**
     * @param string $status
     */
    public function status(string $status)
    {
        $value = explode(',', $status);
        $this->whereIn('synchronize_logs.status', $value);
    }

    /**
     * @param string $entityType
     */
    public function entityType(string $entityType)
    {
        $value = explode(',', $entityType);
        $this->whereIn('synchronize_logs.entity_type', $value);
    }

    /**
     * @param string $entityIds
     */
    public function entityId(string $entityIds)
    {
        $value = explode(',', $entityIds);
        $this->whereIn('synchronize_logs.entity_id', $value);
    }

    public function itemIds(string $itemIds)
    {
        $itemIds = explode(',', $itemIds);
        $this->whereIn('synchronize_logs.entity_id', $itemIds)
            ->where('synchronize_logs.entity_type', SynchronizeLog::ENTITY_TYPE_ITEM);
    }

    /**
     * @param string $method
     */
    public function method(string $method)
    {
        $value = explode(',', $method);
        $this->whereIn('synchronize_logs.method', $value);
    }

    /**
     * @param string $createdAt
     */
    public function createdAt(string $createdDate)
    {
        $dates = explode(',', $createdDate);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('synchronize_logs.created_at', '>=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('synchronize_logs.created_at', [$from, $to]);
        }
    }
}
