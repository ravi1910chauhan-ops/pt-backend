<?php

namespace App\Http\Requests\Api\Receipt;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\ReceiptItemId;
use App\Http\Rules\ReceiptSerial;
use App\Http\Rules\ReceiptTracking;
use App\Http\Rules\SerialEntity;
use App\Http\Rules\SerialExists;
use App\Http\Rules\WarehouseExistsAndEnabled;
use App\Models\Auth\User;
use App\Models\Item\Item;
use App\Models\Receipt\Receipt;
use Illuminate\Validation\Rule;

class ReceiptUpdate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'step' => ['required', 'integer', 'min:1', 'max:5'],
            'deliveryMethod' => ['integer', 'required', 'in:' . implode(',', Receipt::$deliveryMethods)],
            'warehouseId' => ['required', 'integer', new WarehouseExistsAndEnabled()],
            'overrideNoTracking' => [
                Rule::requiredIf(
                    function () {
                        return $this->input('step') >= 2;
                    }
                ),
                'bool'
            ],
            'trackingNumbers' => [
                'bail',
                Rule::requiredIf(
                    function () {
                        return $this->input('step') >= 2
                            && !$this->input('overrideNoTracking')
                            && $this->input('deliveryMethod') != Receipt::DELIVERY_DROP_OFF;
                    }
                ),
                'array',
                Rule::exists('tracking_numbers', 'id'),
                new ReceiptTracking($this->item->id, false)
            ],
            'overrideNoBuyer' => [
                Rule::requiredIf(
                    function () {
                        return $this->input('step') >= 3;
                    }
                ),
                'bool'
            ],
            'buyerId' => [
                Rule::requiredIf(
                    function () {
                        return $this->input('step') >= 3 && !$this->input('overrideNoBuyer');
                    }
                ),
                'integer',
                Rule::exists('users', 'id')->where('role_id', User::ROLE_BUYER),
            ],
            'overrideNoItems' => [
                Rule::requiredIf(
                    function () {
                        return $this->input('step') >= 4;
                    }
                ),
                'bool'
            ],
            'items' => [
                Rule::requiredIf(
                    function () {
                        return $this->input('step') >= 4 && !$this->input('overrideNoItems');
                    }
                ),
                'array', 'filled'
            ],
            'items.*.itemId' => [
                Rule::requiredIf(
                    function () {
                        return $this->input('step') >= 4 && !$this->input('overrideNoItems');
                    }
                ),
                'integer',
                new ReceiptItemId(),
            ],
            'items.*.receivedQuantity' => [
                Rule::requiredIf(
                    function () {
                        return $this->input('step') >= 4 && !$this->input('overrideNoItems');
                    }
                ),
                'integer', ConstantHelper::INT_MIN_1, ConstantHelper::INT_MAX_100000,
            ],
            'items.*.cost' => ['numeric', 'nullable',
                ConstantHelper::DOUBLE_MIN_001, ConstantHelper::NUMERIC_MAX_MILLION],
            'items.*.commission' => ['numeric', 'nullable',
                ConstantHelper::INT_MIN_0, ConstantHelper::NUMERIC_MAX_MILLION],
            'items.*.serials' => ['nullable',
                'bail',
                'array',
                Rule::exists('serials', 'id'),
                new SerialEntity(SerialEntity::ENTITY_RECEIPT, $this->item->id)
            ],
            'notes' => [
                Rule::requiredIf(
                    function () {
                        return $this->input('step') >= 5 && ((($this->input('overrideNoTracking')
                                    && $this->input('deliveryMethod') == Receipt::DELIVERY_SHIP_DIRECT)
                                || $this->input('overrideNoBuyer')
                                || $this->input('overrideNoItems')) &&
                                !$this->item->returnTask);
                    }
                ),
                'string', 'nullable', ConstantHelper::STRING_MAX_2048
            ],
        ];
    }
}
