<?php

namespace App\Http\Requests\Api\TrackingNumber;

use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;
use App\Http\Rules\TrackingNumberExists;
use App\Http\Rules\UniqueNotCurrent;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\RequiredIf;
use Illuminate\Support\Facades\Auth;
use App\Http\Rules\MinMaxZeroNumber;

class TrackingNumberUpdate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $user = Auth::user();
        return [
            'trackingNumber' => [
                new RequiredIf($user->isAdmin() || $user->isManager()),
                'string',
                'min:8',
                'max:40',
                'alpha_num',
                new UniqueNotCurrent(
                    $this->item,
                    'tracking_numbers',
                    'tracking_number',
                    'tracking_number',
                    'tracking_number'
                ),
                Rule::unique('invoice_tracking_numbers', 'tracking_number'),
                new TrackingNumberExists(),
            ],
            'orderNumber' => ['string', 'max:55', 'nullable'],
            'orderAmount' => ['numeric', 'nullable',
                new MinMaxZeroNumber(ConstantHelper::DOUBLE_VALUE_005, ConstantHelper::INT_VALUE_1000000)],
            'notes' => ['string', 'nullable', ConstantHelper::STRING_MAX_2048],
            'otp' => ['integer', 'nullable'],
        ];
    }
}
