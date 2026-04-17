<?php

namespace App\Http\Requests\Api\Payment;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\CanChangePayment;
use App\Http\Rules\CanChangePaymentStatus;
use App\Http\Rules\CanChangeVoidPayment;
use App\Http\Rules\PaymentAmount;
use App\Http\Rules\PaymentReceipt;
use App\Http\Rules\UniqueCheckNumber;
use App\Models\Payment\Payment;

class PaymentChange extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'status' => [
                new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item),
                new CanChangePaymentStatus($this->input('status'), $this->item, true),
                new PaymentAmount(
                    $this->item->user->id,
                    (int)$this->input('status'),
                    $this->item,
                    true
                ),
                'bail',
                'integer',
                'in:' . implode(',', Payment::$statuses)
            ],
            'amount' => [
                new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item),
                'bail',
                'numeric',
                new PaymentAmount($this->item->user->id, (int)$this->input('status'), $this->item),
            ],
            'address' => [new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item), 'bail',
                'string', ConstantHelper::INT_MIN_1, 'max:100'],
            'address2' => [new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item), 'bail', 'max:100'],
            'apt' => [new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item), 'bail',
                'string', 'max:10', 'nullable'],
            'city' => [new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item), 'bail',
                'string', ConstantHelper::INT_MIN_1, 'max:50'],
            'state' => [new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item), 'bail',
                'string', 'max:2', 'state_exists'],
            'zip' => [new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item), 'bail',
                'numeric', 'digits:5'],
            'echeckEmail' => [
                new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item),
                'bail',
                'string',
                'email',
                ConstantHelper::STRING_MAX_255
            ],
            'payToFullName' => [
                new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item),
                'bail',
                'string',
                ConstantHelper::INT_MIN_1,
                ConstantHelper::STRING_MAX_510
            ],
            'memo' => [new CanChangePayment($this->all(), $this->item), new CanChangeVoidPayment($this->item),
                'bail', 'string', 'nullable', ConstantHelper::STRING_MAX_50],
            'achNumber' => [
                new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item),
                'bail',
                'numeric',
            ],
            'routingNumber' => [
                new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item),
                'bail',
                'numeric',
                ConstantHelper::MAX_NINE_DIGITS,
            ],
            'achType' => [
                new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item),
                'bail',
                'integer',
                'in:' . implode(',', Payment::$achTypes)
            ],
            'achFullName' => [
                new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item),
                'bail',
                'string',
                ConstantHelper::INT_MIN_1,
                ConstantHelper::STRING_MAX_510
            ],
            'notes' => [
                new CanChangeVoidPayment($this->item),
                'bail', 'string', ConstantHelper::STRING_MAX_255, 'nullable'],
            'receiptId' => [
                new CanChangeVoidPayment($this->item), 'bail',
                'integer', 'nullable', 'exists:receipts,id', new PaymentReceipt($this->item->user_id)],
            'createdDate' => [new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item), 'bail',
                'integer', 'nullable', 'min:'.strtotime('+1 day', time())],
            'checkNumber' => [new CanChangePayment($this->all(), $this->item),
                new CanChangeVoidPayment($this->item), 'bail',
                'nullable', 'string', 'digits:5',
                new UniqueCheckNumber($this->item->type, $this->item)],
        ];
    }
}
