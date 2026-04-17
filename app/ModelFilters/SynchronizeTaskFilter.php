<?php

namespace App\ModelFilters;

/**
 * Class SynchronizeTaskFilter
 *
 * @package App\ModelFilters
 */
class SynchronizeTaskFilter extends BaseFilter
{
    /**
     * @param int $status
     */
    public function status(int $status)
    {
        $this->where('status', '=', $status);
    }

    /**
     * @param string $type
     */
    public function taskType(string $type)
    {
        $this->where('task_type', '=', $type);
    }
}
