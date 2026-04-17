<?php

namespace App\Http\Requests\Api\Invoice;

use App\Http\Requests\Api\FormRequest;

class InvoicePackageItems extends FormRequest
{
    public const SORT_BY_SKU_ASC = 'sku';
    public const SORT_BY_SKU_DESC = '-sku';
    public const SORT_BY_QUANTITY_ASC = 'quantity';
    public const SORT_BY_QUANTITY_DESC = '-quantity';
    public const SORT_BY_COST_ASC = 'cost';
    public const SORT_BY_COST_DESC = '-cost';
    public const SORT_BY_PRICE_ASC = 'price';
    public const SORT_BY_PRICE_DESC = '-price';
    public const SORT_BY_TOTAL_PRICE_ASC = 'totalPrice';
    public const SORT_BY_TOTAL_PRICE_DESC = '-totalPrice';

    public static array $sortArr = [
        self::SORT_BY_SKU_ASC,
        self::SORT_BY_SKU_DESC,
        self::SORT_BY_QUANTITY_ASC,
        self::SORT_BY_QUANTITY_DESC,
        self::SORT_BY_COST_ASC,
        self::SORT_BY_COST_DESC,
        self::SORT_BY_TOTAL_PRICE_ASC,
        self::SORT_BY_TOTAL_PRICE_DESC,
        self::SORT_BY_PRICE_ASC,
        self::SORT_BY_PRICE_DESC,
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
            self::SORT_BY_SKU_ASC, self::SORT_BY_SKU_DESC => 'items.sku',
            self::SORT_BY_QUANTITY_ASC, self::SORT_BY_QUANTITY_DESC => 'invoice_items.quantity',
            self::SORT_BY_COST_ASC, self::SORT_BY_COST_DESC => 'cost',
            self::SORT_BY_TOTAL_PRICE_ASC, self::SORT_BY_TOTAL_PRICE_DESC => 'total_price',
            self::SORT_BY_PRICE_ASC, self::SORT_BY_PRICE_DESC => 'invoice_items.price',
            default => $value,
        };
    }
}
