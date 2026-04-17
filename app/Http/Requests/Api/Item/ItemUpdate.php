<?php

namespace App\Http\Requests\Api\Item;

use App\Exceptions\MessagesList;
use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\Dimension;
use App\Http\Rules\ImageExists;
use App\Http\Rules\MinMaxZeroNumber;
use App\Http\Rules\UniqueNotCurrent;

class ItemUpdate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'sku' => ['required', 'string', ConstantHelper::STRING_MAX_40,
                'regex:'.ConstantHelper::SKU_PATTERN,
                new UniqueNotCurrent($this->item, 'items', 'id', 'id', 'sku')],
            'title' => ['required', 'string', ConstantHelper::STRING_MAX_255],
            'cost' => ['numeric', 'nullable', ConstantHelper::DOUBLE_MIN_001, ConstantHelper::NUMERIC_MAX_MILLION],
            'doubleVerify' => ['boolean', 'nullable'],
            'serialRequired' => ['boolean', 'nullable'],
            'sellercloudSerialRequired' => ['boolean'],
            'upc' => ['numeric', 'nullable', 'digits_between:11,15',
                new UniqueNotCurrent($this->item, 'items', 'id', 'id', 'upc')],
            'model' => ['string', 'nullable', ConstantHelper::STRING_MAX_55],
            'partNumber' => ['string', 'nullable', ConstantHelper::STRING_MAX_55],
            'brand' => ['string', 'nullable', ConstantHelper::STRING_MAX_55],
            'asin' => ['string', 'nullable', ConstantHelper::STRING_MAX_55],
            'requiredSerialLength' => ['integer', 'nullable',
                new MinMaxZeroNumber(ConstantHelper::INT_VALUE_2, ConstantHelper::INT_VALUE_40)],
            'description' => ['string', 'nullable', ConstantHelper::STRING_MAX_2048],
            'color' => ['string', 'nullable', ConstantHelper::STRING_MAX_55],
            'dimension' => ['string', 'nullable', new Dimension()],
            'weight' => ['numeric', 'nullable',
                new MinMaxZeroNumber(ConstantHelper::DOUBLE_VALUE_001, ConstantHelper::INT_VALUE_2000)],
            'price' => ['numeric', 'nullable',
                new MinMaxZeroNumber(ConstantHelper::VALUE_ZERO, ConstantHelper::INT_VALUE_1000000)],
            'commission' => ['numeric', 'nullable', new MinMaxZeroNumber(
                ConstantHelper::DOUBLE_VALUE_001,
                ConstantHelper::INT_VALUE_1000000
            )],
            'boxQuantity' => ['integer', 'nullable',
                new MinMaxZeroNumber(ConstantHelper::INT_VALUE_1, ConstantHelper::INT_VALUE_1000)],
            'boxWeight' => ['numeric', 'nullable',
                new MinMaxZeroNumber(ConstantHelper::DOUBLE_VALUE_001, ConstantHelper::INT_VALUE_2000)],
            'boxTypeId' => ['nullable', 'integer', 'exists:box_types,id'],
            'imageId' => ['nullable', 'integer', new ImageExists()],
            'sync' => ['bool', 'nullable'],
            'receiveByDate' => ['integer', 'nullable', 'min:0', ConstantHelper::MYSQL_INT_UNSIGNED_MAX],
        ];
    }

    /**
     * @return array
     */
    public function messages(): array
    {
        return [
            'sku.regex' => MessagesList::SKU_REGEX,
        ];
    }
}
