<?php

namespace App\Http\Requests\Api\User;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\EmailUnique;
use App\Models\Auth\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/**
 * Class UpdateUser
 * @property User $user
 * @package App\Http\Requests\Api\User
 */
class UpdateUser extends FormRequest
{
    /**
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
        /** @var User $user */
        $user = Auth::user();
        $required = $user->isAdmin() || $user->isManager() ? '' : 'required';
        return [
            'role' => ['required', 'integer', 'exists:roles,id'],
            'wholesaler' => ['boolean', 'nullable'],
            'email' => ['required', 'string', 'email', ConstantHelper::STRING_MAX_255, new EmailUnique($this->user)],
            'firstName' => ['required', 'string', ConstantHelper::STRING_MAX_255],
            'lastName' => ['required', 'string', ConstantHelper::STRING_MAX_255],
            'businessName' => ['string', ConstantHelper::STRING_MAX_255, 'nullable'],
            'dateOfBirth' => ['date', 'date_format:m/d/Y', 'nullable'],
            'socialSecurity' => ['string', 'nullable', 'digits:9',
                Rule::unique('user_profiles', 'social_security')->whereNot('user_id', $this->user->id)],
            'address' => [$required, 'max:100'],
            'address2' => ['nullable', 'max:100'],
            'apt' => ['max:10', 'nullable'],
            'city' => [$required, 'max:50'],
            'state' => [
                'nullable',
                strlen($required) == 0 ? '' : 'required_if:country,US',
                'string',
                'max:2',
                'state_exists'
            ],
            'country' => [$required, 'nullable', 'string', ConstantHelper::STRING_MAX_255, 'country_exists'],
            'zip' => [$required, 'numeric', 'nullable', 'digits:5'],
            'cellPhone' => [$required, 'string', ConstantHelper::STRING_MAX_255, 'phone_number_mask',
                Rule::unique('user_profiles', 'cell_phone')->whereNot('user_id', $this->user->id)
            ],
            'workPhone' => ['string', 'nullable', ConstantHelper::STRING_MAX_255, 'phone_number_mask'],
            'notificationsReceiving' => ['boolean', 'nullable'],
            'warehouseBinId' => ['integer', 'nullable'],
            'referralSource' => ['nullable', 'string', ConstantHelper::STRING_MAX_255],
            'reasonForJoin' => ['required_if:'.$this->user->role_id == User::ROLE_BUYER, 'integer', 'min:1', 'max:3'],
            'userId' => ['nullable', 'integer',
                Rule::unique('users', 'uid')->whereNot('id', $this->user->id)],
        ];
    }
}
