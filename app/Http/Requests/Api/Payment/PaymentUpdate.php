<?php

namespace App\Http\Requests\Api\Payment;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\CanChangePaymentStatus;
use App\Http\Rules\CanChangeVoidPayment;
use App\Http\Rules\PaymentAmount;
use App\Http\Rules\PaymentReceipt;
use App\Http\Rules\StateRequired;
use App\Http\Rules\UniqueCheckNumber;
use App\Models\Payment\Payment;
use Illuminate\Support\Facades\Auth;

class PaymentUpdate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'userId' => [
                new CanChangeVoidPayment($this->item), 'bail',
                'integer', 'required', 'exists:users,id'],
            'type' => ['integer', 'required', 'in:' . implode(',', Payment::$types)],
            'receiptId' => ['integer', 'nullable', 'exists:receipts,id', new PaymentReceipt($this->input('userId'))],
            'status' => ['integer', 'required', 'in:' . implode(',', Payment::$statuses),
                new CanChangePaymentStatus($this->input('status'), $this->item)],
            'amount' => [
                'numeric',
                'required',
                new PaymentAmount($this->input('userId'), (int)$this->input('status'), $this->item)],
            'address' => [ConstantHelper::REQUIRED_IF_TYPE . Payment::TYPE_CHECK, 'string', 'max:100'],
            'address2' => ['max:100'],
            'apt' => ['string', 'max:10', 'nullable'],
            'city' => [ConstantHelper::REQUIRED_IF_TYPE . Payment::TYPE_CHECK, 'string', 'max:50'],
            'state' => [
                'string',
                'max:2',
                'state_exists',
                new StateRequired(
                    (int)Auth::id(),
                    (int)$this->input('userId'),
                    (int)$this->input('type')
                )
            ],
            'zip' => [ConstantHelper::REQUIRED_IF_TYPE . Payment::TYPE_CHECK, 'numeric', 'digits:5'],
            'echeckEmail' => [
                ConstantHelper::REQUIRED_IF_TYPE . Payment::TYPE_ECHECK,
                'string',
                'email',
                ConstantHelper::STRING_MAX_255
            ],
            'payToFullName' => [
                ConstantHelper::REQUIRED_IF_TYPE . Payment::TYPE_ECHECK,
                'string',
                ConstantHelper::STRING_MAX_510
            ],
            'memo' => ['string', 'nullable', ConstantHelper::STRING_MAX_50],
            'achNumber' => [
                ConstantHelper::REQUIRED_IF_TYPE . Payment::TYPE_ACH,
                'numeric',
            ],
            'routingNumber' => [
                ConstantHelper::REQUIRED_IF_TYPE . Payment::TYPE_ACH,
                'numeric',
                ConstantHelper::MAX_NINE_DIGITS,
            ],
            'achType' => [
                ConstantHelper::REQUIRED_IF_TYPE . Payment::TYPE_ACH,
                'integer',
                'in:' . implode(',', Payment::$achTypes)
            ],
            'achFullName' => [
                ConstantHelper::REQUIRED_IF_TYPE . Payment::TYPE_ACH,
                'string',
                ConstantHelper::STRING_MAX_510
            ],
            'notes' => ['string', ConstantHelper::STRING_MAX_255, 'nullable'],
            'createdDate' => ['integer', 'nullable', 'min:'.strtotime('+1 day', time())],
            'checkNumber' => ['nullable', 'string', 'digits:5',
                new UniqueCheckNumber((int)$this->input('type'), $this->item)],
        ];
    }
}
