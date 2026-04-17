<?php

namespace App\Http\Requests\Api\Receiving;

use App\Http\Requests\Api\FormRequest;

class ReceivingDelete extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer', 'exists:receipts,id'],
        ];
    }
}
