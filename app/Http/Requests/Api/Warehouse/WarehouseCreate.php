<?php

namespace App\Http\Requests\Api\Warehouse;

use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;

class WarehouseCreate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'warehouseId' => ['required', 'string', ConstantHelper::STRING_MAX_55, 'unique:warehouses,warehouse_id'],
            'wholesale' => ['boolean', 'nullable'],
            'address' => ['required', 'string', 'max:100'],
            'apt' => ['string', 'max:10', 'nullable'],
            'city' => ['required', 'string', 'max:50'],
            'state' => ['required', 'string', 'max:2', 'state_exists'],
            'country' => ['required', 'string', ConstantHelper::STRING_MAX_255, 'in:US'],
            'zip' => ['required', 'numeric', 'digits:5'],
        ];
    }
}
