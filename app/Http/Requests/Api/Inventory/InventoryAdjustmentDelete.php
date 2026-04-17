<?php

namespace App\Http\Requests\Api\Inventory;

use App\Http\Requests\Api\FormRequest;

class InventoryAdjustmentDelete extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer', 'exists:inventory_adjustments,id'],
        ];
    }
}
