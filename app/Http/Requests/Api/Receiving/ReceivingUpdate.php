<?php

namespace App\Http\Requests\Api\Receiving;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\ReceiptItemId;
use App\Http\Rules\ReceivingBuyer;
use App\Http\Rules\SerialEntity;
use App\Models\Receipt\Receipt;
use Illuminate\Validation\Rule;
use App\Http\Rules\ReceiptTracking;
use App\Http\Rules\VoidCanBe;

class ReceivingUpdate extends FormRequest
{
    /**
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
        if ($this->item->wpo == false) {
            $receivedQuantity = ['integer', 'nullable', 'min:0', ConstantHelper::INT_MAX_100000];
        } else {
            $receivedQuantity = ['required', 'integer', 'gte:0', ConstantHelper::INT_MAX_100000];
        }
        return [
            'receiptType' => ['integer', 'required', 'in:' . implode(',', Receipt::$receiptTypes)],
            'status' => [
                'bail',
                'integer',
                'required',
                'in:' . implode(',', Receipt::$receiptStatuses),
                new VoidCanBe($this->input('void'))
            ],
            'manualStatus' => ['boolean'],
            'deliveryMethod' => ['integer', 'required', 'in:' . implode(',', Receipt::$deliveryMethods)],
            'warehouseId' => ['required', 'integer', 'exists:warehouses,id'],
            'buyerId' => ['bail', 'nullable', 'integer', new ReceivingBuyer((int)$this->input('receiptType'))],
            'trackingNumbers' => [
                'nullable',
                'bail',
                'array',
                Rule::exists('tracking_numbers', 'id'),
                new ReceiptTracking($this->item ? $this->item->id : null, true)
            ],
            'items' => ['bail', 'array', 'nullable'],
            'items.*.itemId' => ['required', 'integer',
                new ReceiptItemId()],
            'items.*.serials' => ['nullable',
                'bail',
                'array',
                Rule::exists('serials', 'id'),
                new SerialEntity(SerialEntity::ENTITY_RECEIPT, $this->item->id)
            ],
            'items.*.receivedQuantity' => $receivedQuantity,
            'items.*.cost' => ['numeric', 'nullable',
                ConstantHelper::DOUBLE_MIN_001, ConstantHelper::NUMERIC_MAX_MILLION],
            'items.*.commission' => ['numeric', 'nullable',
                ConstantHelper::INT_MIN_0, ConstantHelper::NUMERIC_MAX_MILLION],
            'notes' => [
                Rule::requiredIf(
                    function () {
                        return $this->input('status') == Receipt::STATUS_UNVERIFIED
                            && $this->input('receiptType') == Receipt::RECEIPT_TYPE_RECEIVING
                            && !$this->item->returnTask;
                    }
                ),
                'string',
                'nullable',
                ConstantHelper::STRING_MAX_2048
            ],
        ];
    }
}
