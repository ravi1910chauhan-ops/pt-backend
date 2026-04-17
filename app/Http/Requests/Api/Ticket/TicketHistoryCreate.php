<?php

namespace App\Http\Requests\Api\Ticket;

use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;
use Illuminate\Validation\Rule;

class TicketHistoryCreate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'message' => [
                'required_without:fileIds',
                'string',
                ConstantHelper::INT_MIN_2,
                ConstantHelper::STRING_MAX_2048,
            ],
            'fileIds' => [
                'required_without:message',
                'array',
                'filled',
                'max:10',
                Rule::exists('files', 'id'),
            ],
        ];
    }
}
