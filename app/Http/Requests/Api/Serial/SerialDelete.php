<?php

namespace App\Http\Requests\Api\Serial;

use App\Http\Requests\Api\FormRequest;

class SerialDelete extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer', 'exists:serials,id'],
        ];
    }
}
