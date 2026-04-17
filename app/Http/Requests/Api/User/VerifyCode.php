<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\FormRequest;
use App\Exceptions\MessagesList;
use App\Helpers\ConstantHelper;

class VerifyCode extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'numeric', 'exists:user_tokens,token'],
            'email' => ['email', ConstantHelper::STRING_MAX_255, 'exists:users'],
            'phone' => ['nullable', 'string', ConstantHelper::STRING_MAX_255, 'phone_number_mask',
                'required_without:email', 'exists:user_profiles,cell_phone'],
            'timeOffset' => ['integer', 'nullable'],
        ];
    }
    
    /**
     * Get the error messages for the defined validation rules.
     * @return array
     */
    public function messages(): array
    {
        return [
            'code.exists' => MessagesList::INCORRECT_CODE,
        ];
    }
}
