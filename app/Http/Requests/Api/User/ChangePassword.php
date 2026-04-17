<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;

class ChangePassword extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return !auth()->guest();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'password' => ['required', 'string'],
            'newPassword' => ['required', 'string', ConstantHelper::STRING_MAX_255, 'password'],
            'confirmNewPassword' => ['required', 'string', 'same:newPassword'],
        ];
    }
}
