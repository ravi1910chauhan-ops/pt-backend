<?php

namespace App\Http\Requests\Api\Receiving;

use App\Http\Requests\Api\FormRequest;

class ReceivingList extends FormRequest
{
    public const SORT_BY_ID_ASC = 'id';
    public const SORT_BY_ID_DESC = '-id';
    public const SORT_BY_BUYER_ID_ASC = 'buyer';
    public const SORT_BY_BUYER_ID_DESC = '-buyer';
    public const SORT_BY_VERIFIED_ASC = 'verified';
    public const SORT_BY_VERIFIED_DESC = '-verified';
    public const SORT_BY_VOID_ASC = 'void';
    public const SORT_BY_VOID_DESC = '-void';
    public const SORT_BY_ACTIVE_ASC = 'active';
    public const SORT_BY_ACTIVE_DESC = '-active';
    public const SORT_BY_TYPE_ASC = 'receiptType';
    public const SORT_BY_TYPE_DESC = '-receiptType';
    public const SORT_BY_DELIVERY_ASC = 'deliveryMethod';
    public const SORT_BY_DELIVERY_DESC = '-deliveryMethod';
    public const SORT_BY_WAREHOUSE_ASC = 'warehouseId';
    public const SORT_BY_WAREHOUSE_DESC = '-warehouseId';
    public const SORT_BY_CREATED_AT_ASC = 'createdAt';
    public const SORT_BY_CREATED_AT_DESC = '-createdAt';
    public const SORT_BY_NOTES_ASC = 'notes';
    public const SORT_BY_NOTES_DESC = '-notes';
    public const SORT_BY_CREATED_BY_ASC = 'createdBy';
    public const SORT_BY_CREATED_BY_DESC = '-createdBy';
    public const SORT_BY_ITEMS_COUNT_ASC = 'itemsCount';
    public const SORT_BY_ITEMS_COUNT_DESC = '-itemsCount';
    public const SORT_BY_TOTAL_COST_ASC = 'total';
    public const SORT_BY_TOTAL_COST_DESC = '-total';
    public const SORT_BY_TRACKING_ASC = 'trackingNumbers';
    public const SORT_BY_TRACKING_DESC = '-trackingNumbers';
    public const SORT_BY_ITEMS_RECEIVED_QUANTITY_ASC = 'itemsReceivedQuantity';
    public const SORT_BY_ITEMS_RECEIVED_QUANTITY_DESC = '-itemsReceivedQuantity';
    

    public static array $sortArr = [
        self::SORT_BY_ID_ASC,
        self::SORT_BY_ID_DESC,
        self::SORT_BY_BUYER_ID_ASC,
        self::SORT_BY_BUYER_ID_DESC,
        self::SORT_BY_VERIFIED_ASC,
        self::SORT_BY_VERIFIED_DESC,
        self::SORT_BY_VOID_ASC,
        self::SORT_BY_VOID_DESC,
        self::SORT_BY_ACTIVE_ASC,
        self::SORT_BY_ACTIVE_DESC,
        self::SORT_BY_TYPE_ASC,
        self::SORT_BY_TYPE_DESC,
        self::SORT_BY_DELIVERY_ASC,
        self::SORT_BY_DELIVERY_DESC,
        self::SORT_BY_WAREHOUSE_ASC,
        self::SORT_BY_WAREHOUSE_DESC,
        self::SORT_BY_CREATED_AT_ASC,
        self::SORT_BY_CREATED_AT_DESC,
        self::SORT_BY_NOTES_ASC,
        self::SORT_BY_NOTES_DESC,
        self::SORT_BY_CREATED_BY_ASC,
        self::SORT_BY_CREATED_BY_DESC,
        self::SORT_BY_ITEMS_COUNT_ASC,
        self::SORT_BY_ITEMS_COUNT_DESC,
        self::SORT_BY_TOTAL_COST_ASC,
        self::SORT_BY_TOTAL_COST_DESC,
        self::SORT_BY_TRACKING_ASC,
        self::SORT_BY_TRACKING_DESC,
        self::SORT_BY_ITEMS_RECEIVED_QUANTITY_ASC,
        self::SORT_BY_ITEMS_RECEIVED_QUANTITY_DESC,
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
            'perPage' => ['integer', 'max:10000'],
            'page' => ['integer'],
            'upc' => ['string', 'nullable'],
            'id' => ['integer', 'nullable', 'exists:receipts,id'],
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
            self::SORT_BY_ID_ASC, self::SORT_BY_ID_DESC => 'id',
            self::SORT_BY_CREATED_AT_ASC, self::SORT_BY_CREATED_AT_DESC => 'created_at',
            self::SORT_BY_BUYER_ID_ASC, self::SORT_BY_BUYER_ID_DESC => 'uid',
            self::SORT_BY_VERIFIED_ASC, self::SORT_BY_VERIFIED_DESC => 'status',
            self::SORT_BY_VOID_ASC, self::SORT_BY_VOID_DESC => 'void',
            self::SORT_BY_ACTIVE_ASC, self::SORT_BY_ACTIVE_DESC => 'active',
            self::SORT_BY_TYPE_ASC, self::SORT_BY_TYPE_DESC => 'receipt_type',
            self::SORT_BY_DELIVERY_ASC, self::SORT_BY_DELIVERY_DESC => 'delivery_method',
            self::SORT_BY_WAREHOUSE_ASC, self::SORT_BY_WAREHOUSE_DESC => 'warehouseId',
            self::SORT_BY_NOTES_ASC, self::SORT_BY_NOTES_DESC => 'notes',
            self::SORT_BY_CREATED_BY_ASC, self::SORT_BY_CREATED_BY_DESC => 'createdUid',
            self::SORT_BY_ITEMS_COUNT_ASC, self::SORT_BY_ITEMS_COUNT_DESC => 'items_count',
            self::SORT_BY_TOTAL_COST_ASC, self::SORT_BY_TOTAL_COST_DESC => 'total_cost',
            self::SORT_BY_ITEMS_RECEIVED_QUANTITY_ASC,
                self::SORT_BY_ITEMS_RECEIVED_QUANTITY_DESC => 'items_received_qty',
            default => $value,
        };
    }
}
