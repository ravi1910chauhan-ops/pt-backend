<?php

namespace App\Http\Requests\Api\Invoice;

use App\Http\Requests\Api\FormRequest;

class InvoiceList extends FormRequest
{
    public const SORT_BY_ID_ASC = 'id';
    public const SORT_BY_ID_DESC = '-id';
    public const SORT_BY_CREATED_AT_ASC = 'createdAt';
    public const SORT_BY_CREATED_AT_DESC = '-createdAt';
    public const SORT_BY_BUYER_ASC = 'buyer';
    public const SORT_BY_BUYER_DESC = '-buyer';
    public const SORT_BY_WAREHOUSE_ID_ASC = 'warehouseId';
    public const SORT_BY_WAREHOUSE_ID_DESC = '-warehouseId';
    public const SORT_BY_ITEMS_COUNT_ASC = 'itemsCount';
    public const SORT_BY_ITEMS_COUNT_DESC = '-itemsCount';
    public const SORT_BY_ITEMS_QTY_ASC = 'itemsQuantity';
    public const SORT_BY_ITEMS_QTY_DESC = '-itemsQuantity';
    public const SORT_BY_TOTAL_COST_ASC = 'total';
    public const SORT_BY_TOTAL_COST_DESC = '-total';
    public const SORT_BY_DUE_DATE_ASC = 'dueDate';
    public const SORT_BY_DUE_DATE_DESC = '-dueDate';
    public const SORT_BY_SELLERCLOUD_NUMBER_ASC = 'sellercloudNumber';
    public const SORT_BY_SELLERCLOUD_NUMBER_DESC = '-sellercloudNumber';
    public const SORT_BY_STATUS_ASC = 'status';
    public const SORT_BY_STATUS_DESC = '-status';
    public const SORT_BY_NOTES_ASC = 'notes';
    public const SORT_BY_NOTES_DESC = '-notes';

    public static array $sortArr = [
        self::SORT_BY_ID_ASC,
        self::SORT_BY_ID_DESC,
        self::SORT_BY_CREATED_AT_ASC,
        self::SORT_BY_CREATED_AT_DESC,
        self::SORT_BY_BUYER_ASC,
        self::SORT_BY_BUYER_DESC,
        self::SORT_BY_WAREHOUSE_ID_ASC,
        self::SORT_BY_WAREHOUSE_ID_DESC,
        self::SORT_BY_ITEMS_COUNT_ASC,
        self::SORT_BY_ITEMS_COUNT_DESC,
        self::SORT_BY_ITEMS_QTY_ASC,
        self::SORT_BY_ITEMS_QTY_DESC,
        self::SORT_BY_TOTAL_COST_ASC,
        self::SORT_BY_TOTAL_COST_DESC,
        self::SORT_BY_DUE_DATE_ASC,
        self::SORT_BY_DUE_DATE_DESC,
        self::SORT_BY_SELLERCLOUD_NUMBER_ASC,
        self::SORT_BY_SELLERCLOUD_NUMBER_DESC,
        self::SORT_BY_STATUS_ASC,
        self::SORT_BY_STATUS_DESC,
        self::SORT_BY_NOTES_ASC,
        self::SORT_BY_NOTES_DESC,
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
            'search' => ['string', 'nullable'],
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
            self::SORT_BY_BUYER_ASC, self::SORT_BY_BUYER_DESC => 'uid',
            self::SORT_BY_ITEMS_COUNT_ASC, self::SORT_BY_ITEMS_COUNT_DESC => 'items_count',
            self::SORT_BY_ITEMS_QTY_ASC, self::SORT_BY_ITEMS_QTY_DESC => 'items_quantity',
            self::SORT_BY_TOTAL_COST_ASC, self::SORT_BY_TOTAL_COST_DESC => 'total_cost',
            self::SORT_BY_WAREHOUSE_ID_ASC, self::SORT_BY_WAREHOUSE_ID_DESC => 'warehouseId',
            self::SORT_BY_DUE_DATE_ASC, self::SORT_BY_DUE_DATE_DESC => 'due_date',
            self::SORT_BY_SELLERCLOUD_NUMBER_ASC, self::SORT_BY_SELLERCLOUD_NUMBER_DESC => 'sync_id',
            self::SORT_BY_STATUS_ASC, self::SORT_BY_STATUS_DESC => 'status',
            self::SORT_BY_NOTES_ASC, self::SORT_BY_NOTES_DESC => 'notes',
            default => $value,
        };
    }
}
