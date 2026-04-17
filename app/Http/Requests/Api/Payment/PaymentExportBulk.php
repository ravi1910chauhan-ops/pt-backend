<?php

namespace App\Http\Requests\Api\Payment;

use App\Http\Requests\Api\FormRequest;
use App\Models\Payment\Payment;
use Illuminate\Validation\Rule;
use App\Http\Rules\CanExportPaymentBulk;

class PaymentExportBulk extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'ids' => ['nullable', 'array', 'filled', Rule::exists('payments', 'id'),
                new CanExportPaymentBulk],
            'type' => ['nullable', 'string', 'required_without:ids'],
            'status' => ['nullable', 'string'],
            'createdDate' => ['nullable', 'string'],
        ];
    }
}
