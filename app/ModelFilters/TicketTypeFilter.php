<?php

namespace App\ModelFilters;

/**
 * Class TicketTypeFilter
 *
 * @package App\ModelFilters
 */
class TicketTypeFilter extends BaseFilter
{
    /**
     * @param string $search
     */
    public function search(string $search)
    {
        $this->where('title', 'like', '%' . $search . '%');
    }
    
    /**
     * @param string $createdDate
     */
    public function createdDate(string $createdDate)
    {
        $dates = explode(',', $createdDate);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('ticket_types.created_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('ticket_types.created_at', [$from, $to]);
        }
    }
}
