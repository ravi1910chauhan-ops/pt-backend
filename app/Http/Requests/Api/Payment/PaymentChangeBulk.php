<?php

namespace App\Http\Requests\Api\Payment;

use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\PaymentAmount;
use App\Models\Payment\Payment;
use Illuminate\Validation\Rule;
use App\Http\Rules\CanChangePaymentBulk;
use App\Http\Rules\CanChangePaymentStatus;

class PaymentChangeBulk extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'ids' => [
                'required',
                'array',
                'filled',
                Rule::exists('payments', 'id'),
                new CanChangePaymentBulk,
                new CanChangePaymentStatus($this->input('status'), null, true),
                new PaymentAmount(
                    null,
                    (int)$this->input('status'),
                    $this->input('ids'),
                    true
                ),
            ],
            'status' => ['required', 'integer', 'in:' . implode(',', Payment::$statuses)]
        ];
    }
}
