<?php

namespace App\Http\Requests\Api\Warehouse;

use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;
use App\Http\Rules\WarehouseCanBeDefault;
use App\Http\Rules\WarehouseCanBeDefaultWholesale;
use App\Http\Rules\WarehouseUnique;

class WarehouseUpdate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'warehouseId' => ['required', 'string', ConstantHelper::STRING_MAX_55,
                new WarehouseUnique($this->warehouse)],
            'wholesale' => ['boolean', 'nullable'],
            'default' => ['bail', 'boolean', 'nullable', new WarehouseCanBeDefault($this->warehouse)],
            'private' => ['boolean', 'nullable'],
            'virtual' => ['boolean', 'nullable'],
            'defaultWholesale' => ['bail', 'boolean', 'nullable', new WarehouseCanBeDefaultWholesale($this->warehouse)],
            'address' => ['required', 'string', 'max:100'],
            'address2' => ['string', 'nullable', 'max:100'],
            'apt' => ['string', 'max:10', 'nullable'],
            'city' => ['required', 'string', 'max:50'],
            'state' => ['required', 'string', 'max:2', 'state_exists'],
            'country' => ['required', 'string', ConstantHelper::STRING_MAX_255, 'in:US'],
            'zip' => ['required', 'numeric', 'digits:5'],
        ];
    }
}
