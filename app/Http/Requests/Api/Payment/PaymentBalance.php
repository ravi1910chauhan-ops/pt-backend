<?php

namespace App\Http\Requests\Api\Payment;

use App\Http\Requests\Api\FormRequest;

class PaymentBalance extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [];
    }
}
