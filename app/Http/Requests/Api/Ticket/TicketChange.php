<?php

namespace App\Http\Requests\Api\Ticket;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Ticket\Ticket;
use App\Models\Auth\User;

class TicketChange extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'buyerId' => [
                'integer',
                Rule::exists('users', 'id')->where('role_id', User::ROLE_BUYER),
            ],
            'employeeId' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->whereIn('role_id', [User::ROLE_ADMIN, User::ROLE_MANAGER]),
            ],
            'typeIds' => ['array', 'filled', Rule::exists('ticket_types', 'id')],
            'title' => ['string', 'min:2', 'max:255'],
            'description' => ['string', 'min:2', ConstantHelper::STRING_MAX_2048],
            'priority' => ['integer', 'in:' . implode(',', Ticket::PRIORITIES)],
            'status' => ['integer', 'in:' . implode(',', Ticket::STATUSES)], //TO-DO: add additional validation
        ];
    }
}
