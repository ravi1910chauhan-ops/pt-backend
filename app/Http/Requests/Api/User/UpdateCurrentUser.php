<?php

namespace App\Http\Requests\Api\User;

use App\Exceptions\MessagesList;
use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;
use App\Http\Rules\EmailUnique;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateCurrentUser extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'firstName' => ['required', 'string', ConstantHelper::STRING_MAX_255],
            'lastName' => ['required', 'string', ConstantHelper::STRING_MAX_255],
            'businessName' => ['string', ConstantHelper::STRING_MAX_255, 'nullable'],
            'dateOfBirth' => ['date', 'date_format:m/d/Y', 'nullable'],
            'socialSecurity' => ['string', 'nullable', 'digits:9',
                Rule::unique('user_profiles', 'social_security')->whereNot('user_id', Auth::id())
            ],
            'address' => ['required', 'string', 'max:100'],
            'address2' => ['string', 'nullable', 'max:100'],
            'apt' => ['string', 'max:10', 'nullable'],
            'city' => ['required', 'string', 'max:50'],
            'state' => ['nullable', 'required_if:country,US', 'string', 'max:2', 'state_exists'],
            'country' => ['required', 'string', ConstantHelper::STRING_MAX_255, 'country_exists'],
            'zip' => ['required', 'numeric', 'digits:5'],
            'cellPhone' => [
                'required',
                'string',
                ConstantHelper::STRING_MAX_255,
                'phone_number_mask',
                Rule::unique('user_profiles', 'cell_phone')->whereNot('user_id', Auth::user()->id)
            ],
            'workPhone' => ['string', 'nullable', ConstantHelper::STRING_MAX_255, 'phone_number_mask'],
            'notificationsReceiving' => ['boolean', 'nullable'],
        ];
    }

    /**
     * @return array
     */
    public function messages()
    {
        return [
            'dateOfBirth.date_format' => MessagesList::DATE_REGEX
        ];
    }
}
