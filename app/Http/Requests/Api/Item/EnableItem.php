<?php

namespace App\Http\Requests\Api\Item;

use App\Http\Requests\Api\FormRequest;

class EnableItem extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer', 'exists:items,id'],
            'enable' => ['required', 'boolean'],
        ];
    }
}
