<?php

namespace App\ModelFilters;

/**
 * Class BackupTaskFilter
 *
 * @package App\ModelFilters
 */
class BackupTaskFilter extends BaseFilter
{
    /**
     * @param string $search
     */
    public function search(string $search)
    {
        $this->where('backup_tasks.task_type', 'like', '%' . $search . '%')
            ->orWhere('backup_tasks.created_by', 'like', '%' . $search . '%');
    }

    /**
     * @param int $status
     */
    public function status(int $status)
    {
        $this->where('backup_tasks.status', '=', $status);
    }

    /**
     * @param string $type
     */
    public function taskType(string $type)
    {
        $this->where('backup_tasks.task_type', '=', $type);
    }
    
    /**
     * @param string $createdDate
     */
    public function createdDate(string $createdDate)
    {
        $dates = explode(',', $createdDate);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('backup_tasks.created_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('backup_tasks.created_at', [$from, $to]);
        }
    }
}
