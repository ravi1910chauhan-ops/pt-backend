<?php

namespace App\Http\Requests\Api\Ticket;

use App\Http\Requests\Api\FormRequest;
use App\Models\Ticket\Ticket;

class TicketChangeStatus extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'integer', 'in:' . implode(',', Ticket::STATUSES)],
        ];
    }
}
