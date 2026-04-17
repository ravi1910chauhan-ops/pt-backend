<?php

namespace App\Http\Requests\Api\Inventory;

use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;

class InventoryAdjustmentCreate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'warehouseId' => ['required', 'integer', 'exists:warehouses,id'],
            'sku' => ['required', 'string', ConstantHelper::STRING_MAX_40, 'exists:items,sku'],
            'quantity' => ['required', 'integer', ConstantHelper::MYSQL_INT_MIN, ConstantHelper::MYSQL_INT_MAX],
            'notes' => ['required', 'string', ConstantHelper::STRING_MAX_2048],
        ];
    }
}
