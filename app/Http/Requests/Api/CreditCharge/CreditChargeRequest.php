<?php

namespace App\Http\Requests\Api\CreditCharge;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\WholesaleBuyer;
use App\Models\Auth\User;
use App\Models\CreditCharge\CreditCharge;
use Illuminate\Validation\Rule;

class CreditChargeRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'buyerId' => [
                'integer',
                'required',
                Rule::exists('users', 'id')->where('role_id', User::ROLE_BUYER),
            ],
            'type' => ['integer', 'required', 'in:' . implode(',', CreditCharge::$types)],
            'amount' => ['required', 'numeric', ConstantHelper::DOUBLE_MIN_001, ConstantHelper::INT_MAX_1000000],
            'notes' => [
                'string', 'required', ConstantHelper::STRING_MAX_255,
            ],
        ];
    }
}
