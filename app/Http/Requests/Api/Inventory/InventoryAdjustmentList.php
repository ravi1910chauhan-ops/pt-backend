<?php

namespace App\Http\Requests\Api\Inventory;

use App\Http\Requests\Api\FormRequest;

class InventoryAdjustmentList extends FormRequest
{
    public const SORT_BY_ID_ASC = 'id';
    public const SORT_BY_ID_DESC = '-id';
    public const SORT_BY_CREATED_AT_ASC = 'createdAt';
    public const SORT_BY_CREATED_AT_DESC = '-createdAt';
    public const SORT_BY_SKU_ASC = 'sku';
    public const SORT_BY_SKU_DESC = '-sku';
    public const SORT_BY_QTY_ASC = 'quantity';
    public const SORT_BY_QTY_DESC = '-quantity';
    public const SORT_BY_COST_ASC = 'cost';
    public const SORT_BY_COST_DESC = '-cost';
    public const SORT_BY_TOTAL_COST_ASC = 'totalCost';
    public const SORT_BY_TOTAL_COST_DESC = '-totalCost';
    public const SORT_BY_WAREHOUSE_ID_ASC = 'warehouseId';
    public const SORT_BY_WAREHOUSE_ID_DESC = '-warehouseId';
    public const SORT_BY_NOTES_ASC = 'notes';
    public const SORT_BY_NOTES_DESC = '-notes';
    public const SORT_BY_CREATED_BY_ASC = 'createdBy';
    public const SORT_BY_CREATED_BY_DESC = '-createdBy';

    public static array $sortArr = [
        self::SORT_BY_ID_ASC,
        self::SORT_BY_ID_DESC,
        self::SORT_BY_CREATED_AT_ASC,
        self::SORT_BY_CREATED_AT_DESC,
        self::SORT_BY_SKU_ASC,
        self::SORT_BY_SKU_DESC,
        self::SORT_BY_QTY_ASC,
        self::SORT_BY_QTY_DESC,
        self::SORT_BY_COST_ASC,
        self::SORT_BY_COST_DESC,
        self::SORT_BY_TOTAL_COST_ASC,
        self::SORT_BY_TOTAL_COST_DESC,
        self::SORT_BY_WAREHOUSE_ID_ASC,
        self::SORT_BY_WAREHOUSE_ID_DESC,
        self::SORT_BY_NOTES_ASC,
        self::SORT_BY_NOTES_DESC,
        self::SORT_BY_CREATED_BY_ASC,
        self::SORT_BY_CREATED_BY_DESC,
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
            'search' => ['string', 'min:1', 'max:255'],
            'sort' => [
                'string',
                'in:' . implode(',', self::$sortArr)
            ],
        ];
    }

    /**
     * @param string|null $value
     * @return string|null
     */
    public function getFieldName(?string $value):? string
    {
        return match ($value) {
            self::SORT_BY_ID_ASC, self::SORT_BY_ID_DESC => 'id',
            self::SORT_BY_CREATED_AT_ASC, self::SORT_BY_CREATED_AT_DESC => 'created_at',
            self::SORT_BY_SKU_ASC, self::SORT_BY_SKU_DESC => 'sku',
            self::SORT_BY_QTY_ASC, self::SORT_BY_QTY_DESC => 'quantity',
            self::SORT_BY_COST_ASC, self::SORT_BY_COST_DESC => 'cost',
            self::SORT_BY_TOTAL_COST_ASC, self::SORT_BY_TOTAL_COST_DESC => 'total_cost',
            self::SORT_BY_WAREHOUSE_ID_ASC, self::SORT_BY_WAREHOUSE_ID_DESC => 'warehouseId',
            self::SORT_BY_NOTES_ASC, self::SORT_BY_NOTES_DESC => 'notes',
            self::SORT_BY_CREATED_BY_ASC, self::SORT_BY_CREATED_BY_DESC => 'created_by',
            default => $value,
        };
    }
}
