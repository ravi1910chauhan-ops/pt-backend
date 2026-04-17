<?php

namespace App\Http\Requests\Api\Warehouse;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;

class WarehouseInventory extends FormRequest
{
    public const SORT_BY_SKU_ASC = 'sku';
    public const SORT_BY_SKU_DESC = '-sku';
    public const SORT_BY_STATUS_ASC = 'status';
    public const SORT_BY_STATUS_DESC = '-status';
    public const SORT_BY_INVENTORY_ASC = 'inventory';
    public const SORT_BY_INVENTORY_DESC = '-inventory';
    public const SORT_BY_COST_ASC = 'cost';
    public const SORT_BY_COST_DESC = '-cost';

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
            'perPage' => ['integer', 'max:10000'],
            'page' => ['integer'],
            'sort' => ['string', 'in:sku,-sku,status,-status,inventory,-inventory,cost,-cost'],
            'search' => ['string', ConstantHelper::INT_MIN_1, ConstantHelper::STRING_MAX_255],
            'itemIds' => ['string', 'nullable'],
        ];
    }

    /**
     * @param string|null $value
     * @return string|null
     */
    public function getFieldName(?string $value):? string
    {
        return match ($value) {
            self::SORT_BY_SKU_ASC, self::SORT_BY_SKU_DESC => 'sku',
            self::SORT_BY_STATUS_ASC, self::SORT_BY_STATUS_DESC => 'status',
            self::SORT_BY_INVENTORY_ASC, self::SORT_BY_INVENTORY_DESC => 'inventory',
            self::SORT_BY_COST_ASC, self::SORT_BY_COST_DESC => 'cost',
            default => $value,
        };
    }
}
