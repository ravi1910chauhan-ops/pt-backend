<?php

namespace App\ModelFilters;

use App\Models\Ticket\Ticket;
use App\Models\File\FileRelation;

/**
 * Class TicketFilter
 *
 * @package App\ModelFilters
 */
class TicketFilter extends BaseFilter
{
    /**
     * @param string $status
     */
    public function status(string $status)
    {
        $value = explode(',', $status);
        $this->whereIn('tickets.status', $value);
    }


    /**
     * @param string $type
     */
    public function type(string $type)
    {
        $value = explode(',', $type);
        $this->related('types', function ($query) use ($value) {
            return $query->whereIn('ticket_type_relations.ticket_type_id', $value);
        });
    }

    /**
     * @param string $priority
     */
    public function priority(string $priority)
    {
        $value = explode(',', $priority);
        $this->whereIn('tickets.priority', $value);
    }

    /**
     * @param string $buyerIds
     */
    public function buyerIds(string $buyerIds)
    {
        $value = explode(',', $buyerIds);
        $this->whereIn('tickets.buyer_id', $value);
    }

    /**
     * @param string $employeeIds
     */
    public function employeeIds(string $employeeIds)
    {
        $value = explode(',', $employeeIds);
        $this->whereIn('tickets.employee_id', $value);
    }

    /**
     * @param string $createdDate
     */
    public function createdDate(string $createdDate)
    {
        $dates = explode(',', $createdDate);
        if (count($dates) === 1) {
            $from = (int)$dates[0];
            $this->where('tickets.created_at', '=', $from);
        }
        if (count($dates) === 2) {
            $from = (int)$dates[0];
            $to = (int)$dates[1];
            $this->whereBetween('tickets.created_at', [$from, $to]);
        }
    }

    /**
     * @param string $value
     */
    public function lastMessage(string $value)
    {
        $value = explode(',', $value);
        if (in_array('buyer', $value)) {
            $this->where('last_message_role', Ticket::LAST_MESSAGE_BUYER);
        }

        if (in_array('employee', $value)) {
            $this->where('last_message_role', Ticket::LAST_MESSAGE_EMPLOYEE);
        }
    }

    /**
     * @param string $value
     */
    public function files(string $value)
    {
        $values = explode(',', $value);
        foreach ($values as $value) {
            if ($value) {
                $this->where('file_relations.model', FileRelation::MODEL_TICKET)
                    ->whereNotNull('file_relations.model_id')
                    ->whereNull('file_relations.deleted_at');
            }
            if (!$value) {
                $this->whereDoesntHave('files');
            }
        }
    }
}
