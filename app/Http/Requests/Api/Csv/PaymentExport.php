<?php

namespace App\Http\Requests\Api\Csv;

use App\Http\Requests\Api\Payment\PaymentList;

class PaymentExport extends PaymentList
{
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
            'sort' => ['string', 'in:' . implode(',', self::$sortArr)],
            'search' => ['string', 'nullable'],
            'status' => ['string', 'nullable'],
            'type' => ['string', 'nullable'],
            'createdDate' => ['string', 'nullable'],
        ];
    }
}
