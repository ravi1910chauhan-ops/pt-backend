<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\UserCanBeDeleted;

class UserDelete extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => ['bail', 'required', 'integer', 'exists:users,id', new UserCanBeDeleted()],
        ];
    }
}
