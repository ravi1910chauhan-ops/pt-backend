<?php

namespace App\Http\Requests\Api\Warehouse;

use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\WarehouseCanBeDeleted;

class WarehouseDelete extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer', 'exists:warehouses,id', new WarehouseCanBeDeleted()],
        ];
    }
}
