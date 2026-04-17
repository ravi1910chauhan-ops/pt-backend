<?php

namespace App\Http\Requests\Api\User;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Exceptions\MessagesList;

class SendPhoneCode extends FormRequest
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
            'phone' => [
                'required',
                'string',
                ConstantHelper::STRING_MAX_255,
                'phone_number_mask',
                'exists:user_profiles,cell_phone'
            ],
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
