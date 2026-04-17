<?php

namespace App\Http\Requests\Api\Receiving;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\ReceiptItemId;
use App\Http\Rules\ReceivingBuyer;
// xml_error_string      
use App\Http\Rules\SerialEntity;
use App\Models\Receipt\Receipt;
use Illuminate\Validation\Rule;
use App\Http\Rules\ReceiptTracking;
use App\Http\Rules\VoidCanBe;

class ReceivingCreate extends FormRequest
{
    /**z
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'receiptType' => ['integer', 'required', 'in:' . implode(',', Receipt::$receiptTypes)],
            'status' => [
                'bail',
                'integer',
                'required',
                'in:' . implode(',', Receipt::$receiptStatuses),
                new VoidCanBe($this->input('void')),
            ],
            'manualStatus' => ['boolean'],
            'deliveryMethod' => ['integer', 'required', 'in:' . implode(',', Receipt::$deliveryMethods)],
            'warehouseId' => ['required', 'integer', 'exists:warehouses,id'],
            'trackingNumbers' => [
                'bail',
                'nullable',
                'array',
                Rule::exists('tracking_numbers', 'id'),
                new ReceiptTracking(null, true)
            ],
            'buyerId' => ['bail', 'nullable', 'integer', new ReceivingBuyer((int)$this->input('receiptType'))],
            'void' => ['required', 'bool'],
            'active' => ['required', 'bool'],
            'items' => ['bail', 'array', 'nullable'],
            'items.*.itemId' => ['required', 'integer',
                new ReceiptItemId()],
            'items.*.serials' => ['nullable',
                'bail',
                'array',
                Rule::exists('serials', 'id'),
                new SerialEntity(SerialEntity::ENTITY_RECEIPT)
            ],
            'items.*.quantity' => ['integer', ConstantHelper::INT_MIN_1, ConstantHelper::INT_MAX_100000],
            'items.*.receivedQuantity' => ['integer', 'nullable', 'min:0', ConstantHelper::INT_MAX_100000],
            'items.*.cost' => ['numeric', 'nullable',
                ConstantHelper::DOUBLE_MIN_001, ConstantHelper::NUMERIC_MAX_MILLION],
            'items.*.commission' => ['numeric', 'nullable',
                ConstantHelper::INT_MIN_0, ConstantHelper::NUMERIC_MAX_MILLION],
            'notes' => [
                Rule::requiredIf(
                    function () {
                        return $this->input('status') == Receipt::STATUS_UNVERIFIED
                            && $this->input('receiptType') == Receipt::RECEIPT_TYPE_RECEIVING;
                    }
                ),
                'string', 'nullable', ConstantHelper::STRING_MAX_2048
            ],
        ];
    }
}
