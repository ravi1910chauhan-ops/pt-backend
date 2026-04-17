<?php

namespace App\Http\Requests\Api\ReturnTask;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\ReturnTicketBuyerExists;
use App\Models\Auth\User;
use App\Models\Ticket\TicketType;
use Illuminate\Validation\Rule;

class ReturnTicketCreate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $returnTicketTypes = TicketType::query()->whereIn('title', [
            'Item Damage',
            'Item Missing',
            'Wrong Item Received',
            'Item Not Active',
            'Buyer Request',
        ])->pluck('id')->toArray();
        return [
            'buyerId' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role_id', User::ROLE_BUYER),
                new ReturnTicketBuyerExists($this->returnTask, (int)$this->input('buyerId')),
            ],
            'typeIds' => [
                'required',
                'nullable',
                'array',
                'filled',
                'in:' . implode(',', $returnTicketTypes)
            ],
            'title' => ['required', 'string', 'min:2', 'max:255'],
            'description' => ['required', 'string', 'min:2', ConstantHelper::STRING_MAX_2048],
            'fileIds' => ['nullable', 'array', 'filled', 'max:10', Rule::exists('files', 'id')],
        ];
    }
}
