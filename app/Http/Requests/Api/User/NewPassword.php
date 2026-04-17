<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\FormRequest;
use App\Exceptions\MessagesList;
use App\Helpers\ConstantHelper;

class NewPassword extends FormRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'resetToken' => ['required', 'string', 'min:2', 'exists:user_tokens,token'],
            'password' => ['required', 'string', ConstantHelper::STRING_MAX_255, 'password', 'same:confirmPassword'],
            'confirmPassword' => ['required', 'string', ConstantHelper::STRING_MAX_255, 'password', 'same:password'],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     * @return array
     */
    public function authorize()
    {
        return true;
    }
    
    /**
     * Get the error messages for the defined validation rules.
     * @return array
     */
    public function messages(): array
    {
        return [
            'password.same' => MessagesList::PASSWORD_NOT_EQUAL,
            'confirmPassword.same' => MessagesList::CONFIRM_PASSWORD_NOT_EQUAL,
        ];
    }
}
