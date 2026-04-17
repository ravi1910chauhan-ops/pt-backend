<?php

namespace App\ModelFilters;

/**
 * Class BoxTypeFilter
 *
 * @package App\ModelFilters
 */
class BoxTypeFilter extends BaseFilter
{
    /**
     * @param string $search
     */
    public function search(string $search)
    {
        $this->where('name', 'like', $search . '%');
    }
}
