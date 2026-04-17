<?php

namespace App\Http\Requests\Api\Receiving;

use App\Http\Requests\Api\FormRequest;

class ReceivingPackageItems extends FormRequest
{
    public const SORT_BY_SKU_ASC = 'sku';
    public const SORT_BY_SKU_DESC = '-sku';
    public const SORT_BY_QUANTITY_ASC = 'quantity';
    public const SORT_BY_QUANTITY_DESC = '-quantity';
    public const SORT_BY_COST_ASC = 'cost';
    public const SORT_BY_COST_DESC = '-cost';
    public const SORT_BY_TOTAL_COST_ASC = 'totalCost';
    public const SORT_BY_TOTAL_COST_DESC = '-totalCost';

    public static array $sortArr = [
        self::SORT_BY_SKU_ASC,
        self::SORT_BY_SKU_DESC,
        self::SORT_BY_QUANTITY_ASC,
        self::SORT_BY_QUANTITY_DESC,
        self::SORT_BY_COST_ASC,
        self::SORT_BY_COST_DESC,
        self::SORT_BY_TOTAL_COST_ASC,
        self::SORT_BY_TOTAL_COST_DESC,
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
    public function rules()
    {
        return [
            'sort' => ['string', 'in:' . implode(',', self::$sortArr)],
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
            self::SORT_BY_QUANTITY_ASC, self::SORT_BY_QUANTITY_DESC => 'quantity',
            self::SORT_BY_COST_ASC, self::SORT_BY_COST_DESC => 'cost',
            self::SORT_BY_TOTAL_COST_ASC, self::SORT_BY_TOTAL_COST_DESC => 'total_cost',
            default => $value,
        };
    }
}
