<?php

namespace App\Http\Requests\Api\Receipt;

use App\Exceptions\MessagesList;
use App\Http\Requests\Api\FormRequest;
use Illuminate\Validation\Rule;

class SearchReceiptTracking extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'trackingNumber' => [
                'required',
                'string',
                'min:1',
                'max:40',
                Rule::exists('tracking_numbers', 'tracking_number')->whereNotNull('receipt_id'),
            ],
        ];
    }

    /**
     * @return string[]
     */
    public function messages(): array
    {
        return [
            'trackingNumber.exists' => MessagesList::SEARCH_TRACKING_NUMBER_NOT_FOUND
        ];
    }
}
