<?php

namespace App\Http\Requests\Api\Item;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;

class ItemList extends FormRequest
{
    public const SORT_BY_TITLE_ASC = 'title';
    public const SORT_BY_TITLE_DESC = '-title';
    public const SORT_BY_SKU_ASC = 'sku';
    public const SORT_BY_SKU_DESC = '-sku';
    public const SORT_BY_STATUS_ASC = 'status';
    public const SORT_BY_STATUS_DESC = '-status';
    public const SORT_BY_UPC_ASC = 'upc';
    public const SORT_BY_UPC_DESC = '-upc';
    public const SORT_BY_COST_ASC = 'cost';
    public const SORT_BY_COST_DESC = '-cost';
    public const SORT_BY_INVENTORY_ASC = 'inventory';
    public const SORT_BY_INVENTORY_DESC = '-inventory';
    public const SORT_BY_CREATED_ASC = 'created';
    public const SORT_BY_CREATED_DESC = '-created';

    public static array $sortArr = [
        self::SORT_BY_TITLE_ASC,
        self::SORT_BY_TITLE_DESC,
        self::SORT_BY_SKU_ASC,
        self::SORT_BY_SKU_DESC,
        self::SORT_BY_STATUS_ASC,
        self::SORT_BY_STATUS_DESC,
        self::SORT_BY_UPC_ASC,
        self::SORT_BY_UPC_DESC,
        self::SORT_BY_COST_ASC,
        self::SORT_BY_COST_DESC,
        self::SORT_BY_INVENTORY_ASC,
        self::SORT_BY_INVENTORY_DESC,
        self::SORT_BY_CREATED_ASC,
        self::SORT_BY_CREATED_DESC,
    ];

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
            'sort' => ['string', 'in:' . implode(',', self::$sortArr)],
            'search' => ['string', ConstantHelper::INT_MIN_1, ConstantHelper::STRING_MAX_255],
            'sku' => ['string', ConstantHelper::INT_MIN_1, ConstantHelper::STRING_MAX_255],
            'upc' => ['string', ConstantHelper::INT_MIN_1, ConstantHelper::STRING_MAX_15],
            'warehouseId' => ['string', 'nullable', 'exists:warehouses,id'],
        ];
    }

    /**
     * @param string $value
     * @return string
     */
    public function getFieldName(?string $value):? string
    {
        return match ($value) {
            self::SORT_BY_TITLE_ASC, self::SORT_BY_TITLE_DESC => 'title',
            self::SORT_BY_SKU_ASC, self::SORT_BY_SKU_DESC => 'sku',
            self::SORT_BY_CREATED_ASC, self::SORT_BY_CREATED_DESC => 'created_at',
            self::SORT_BY_UPC_ASC, self::SORT_BY_UPC_DESC => 'upc',
            self::SORT_BY_STATUS_ASC, self::SORT_BY_STATUS_DESC => 'status',
            self::SORT_BY_COST_ASC, self::SORT_BY_COST_DESC => 'cost',
            self::SORT_BY_INVENTORY_ASC, self::SORT_BY_INVENTORY_DESC => 'inventory',
            default => $value,
        };
    }
}
