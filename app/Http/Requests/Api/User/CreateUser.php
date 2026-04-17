<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;

class CreateUser extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'role' => ['required', 'integer', 'exists:roles,id'],
            'wholesaler' => ['boolean', 'nullable'],
            'email' => ['required', 'string', 'email', ConstantHelper::STRING_MAX_255, 'unique:users'],
            'firstName' => ['required', 'string', ConstantHelper::STRING_MAX_255],
            'lastName' => ['required', 'string', ConstantHelper::STRING_MAX_255],
            'businessName' => ['string', ConstantHelper::STRING_MAX_255, 'nullable'],
            'address' => ['required', 'string', 'max:100'],
            'cellPhone' => ['required', 'string', 'phone_number_mask',
                ConstantHelper::STRING_MAX_255, 'unique:user_profiles,cell_phone'],
            'workPhone' => ['string', 'nullable', 'phone_number_mask', ConstantHelper::STRING_MAX_255],
            'apt' => ['string', 'max:10', 'nullable'],
            'city' => ['required', 'string', 'max:50'],
            'state' => ['nullable', 'required_if:country,US', 'string', 'max:2', 'state_exists'],
            'country' => ['required', 'string', ConstantHelper::STRING_MAX_255, 'country_exists'],
            'zip' => ['required', 'numeric', 'digits:5'],
            'notificationsReceiving' => ['boolean', 'nullable'],
        ];
    }
}
