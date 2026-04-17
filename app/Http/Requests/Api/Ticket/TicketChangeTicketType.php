<?php

namespace App\Http\Requests\Api\Ticket;

use App\Http\Requests\Api\FormRequest;
use Illuminate\Validation\Rule;

class TicketChangeTicketType extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('ticket_types', 'title')
                    ->ignore($this->id, 'id')->whereNull('deleted_at')
            ],
        ];
    }

    /**
     * @return array
     */
    public function messages(): array
    {
        return [
            'title.unique' => 'Type ' . $this->input('title') . ' has already been taken.'
        ];
    }
}
