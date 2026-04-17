<?php

namespace App\Http\Requests\Api\Ticket;

use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;
use Illuminate\Validation\Rule;
use App\Models\Auth\User;
use App\Models\Ticket\Ticket;

class TicketCreate extends FormRequest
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
            'typeIds' => ['required', 'nullable', 'array', 'filled', Rule::exists('ticket_types', 'id')],
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'description' => ['required', 'string', 'min:2', ConstantHelper::STRING_MAX_2048],
            'priority' => ['required', 'integer', 'in:' . implode(',', Ticket::PRIORITIES)],
            'fileIds' => ['nullable', 'array', 'filled', 'max:10', Rule::exists('files', 'id')],
        ];
    }
}
