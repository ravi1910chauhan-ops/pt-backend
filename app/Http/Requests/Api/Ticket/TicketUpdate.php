<?php

namespace App\Http\Requests\Api\Ticket;

use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;
use Illuminate\Validation\Rule;
use App\Models\Auth\User;
use App\Models\Ticket\Ticket;

class TicketUpdate extends FormRequest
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
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role_id', User::ROLE_BUYER),
            ],
            'employeeId' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->whereIn('role_id', [User::ROLE_ADMIN, User::ROLE_MANAGER]),
            ],
            'priority' => ['required', 'integer', 'in:' . implode(',', Ticket::PRIORITIES)],
        ];
    }
}
