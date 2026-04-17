<?php

namespace App\Http\Requests\Api\Csv;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\Item\ItemList;

class ItemExport extends ItemList
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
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
        return [
            'sort' => ['string', 'in:' . implode(',', self::$sortArr)],
            'search' => ['string', 'nullable'],
            'status' => ['integer', 'nullable'],
            'sku' => ['string', ConstantHelper::INT_MIN_1, ConstantHelper::STRING_MAX_255],
            'upc' => ['string', ConstantHelper::INT_MIN_1, ConstantHelper::STRING_MAX_12],
        ];
    }
}
