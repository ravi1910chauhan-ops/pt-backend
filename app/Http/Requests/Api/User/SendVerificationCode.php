<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;

class SendVerificationCode extends FormRequest
{
    public const METHOD_EMAIL = 'email';
    public const METHOD_PHONE = 'phone';
    
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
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
            'email' => ['string', ConstantHelper::STRING_MAX_255, 'email', 'exists:users', 'required_if:method,email'],
            'phone' => ['nullable', 'string', ConstantHelper::STRING_MAX_255, 'phone_number_mask',
                'required_if:method,phone', 'exists:user_profiles,cell_phone'],
            'method' => ['required', 'string', 'in:email,phone'],
        ];
    }
}
