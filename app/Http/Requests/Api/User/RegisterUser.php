<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;

class RegisterUser extends FormRequest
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
            'email' => ['required', 'string', 'email',
                ConstantHelper::STRING_MAX_255, 'unique:users'],
            'password' => ['required', 'string', ConstantHelper::STRING_MAX_255, 'password'],
            'confirmPassword' => ['required', 'string', 'same:password'],
            'firstName' => ['required', 'string', ConstantHelper::STRING_MAX_255],
            'lastName' => ['required', 'string', ConstantHelper::STRING_MAX_255],
            'businessName' => ['string', 'nullable', ConstantHelper::STRING_MAX_255],
            'address' => ['required', 'string', 'max:100'],
            'apt' => ['string', 'max:10', 'nullable'],
            'city' => ['required', 'string', 'max:50'],
            'state' => ['nullable', 'required_if:country,US', 'string', 'max:2', 'state_exists'],
            'country' => ['required', 'string', ConstantHelper::STRING_MAX_255, 'country_exists'],
            'zip' => ['required', 'numeric', 'digits:5'],
            'cellPhone' => ['required', 'string', 'phone_number_mask',
                ConstantHelper::STRING_MAX_255, 'unique:user_profiles,cell_phone'],
            'workPhone' => ['string', 'nullable', 'phone_number_mask', ConstantHelper::STRING_MAX_255],
            'referralSource' => ['string', 'nullable', ConstantHelper::STRING_MAX_255],
            'reasonForJoin' => ['integer', 'nullable', 'min:1', 'max:3'],
            'termsAndConditions' => ['required', 'integer', 'in:1'],
        ];
    }

    /**
     *  Filters to be applied to the input.
     *
     * @return array
     */
    public function filters()
    {
        return [
            'email' => 'trim',
        ];
    }
}
