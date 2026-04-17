<?php

namespace App\Http\Requests\Api\CreditCharge;

use App\Http\Requests\Api\FormRequest;

class CreditChargeDelete extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer', 'exists:credit_charges,id'],
        ];
    }
}
