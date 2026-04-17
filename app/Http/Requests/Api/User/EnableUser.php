<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\FormRequest;

class EnableUser extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => ['integer', 'exists:users,id'],
            'enable' => ['required', 'boolean'],
        ];
    }
}
