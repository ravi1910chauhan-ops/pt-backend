<?php

namespace App\Http\Requests\Api\ReturnTask;

use App\Http\Requests\Api\FormRequest;

class ReturnTaskList extends FormRequest
{
    public const SORT_BY_ID_ASC = 'id';
    public const SORT_BY_ID_DESC = '-id';
    public const SORT_BY_STATUS_ASC = 'status';
    public const SORT_BY_STATUS_DESC = '-status';
    public const SORT_BY_SKU_ASC = 'sku';
    public const SORT_BY_SKU_DESC = '-sku';
    public const SORT_BY_WAREHOUSE_ID_ASC = 'warehouse';
    public const SORT_BY_WAREHOUSE_ID_DESC = '-warehouse';
    public const SORT_BY_TICKET_ID_ASC = 'ticketId';
    public const SORT_BY_TICKET_ID_DESC = '-ticketId';
    public const SORT_BY_RECEIPT_ID_ASC = 'receiptId';
    public const SORT_BY_RECEIPT_ID_DESC = '-receiptId';
    public const SORT_BY_CREATED_AT_ASC = 'createdAt';
    public const SORT_BY_CREATED_AT_DESC = '-createdAt';
    public const SORT_BY_MODIFIED_AT_ASC = 'updatedAt';
    public const SORT_BY_MODIFIED_AT_DESC = '-updatedAt';
    public const SORT_BY_CREATED_BY_ASC = 'createdBy';
    public const SORT_BY_CREATED_BY_DESC = '-createdBy';
    public const SORT_BY_TICKET_BUYER_ASC = 'ticketBuyer';
    public const SORT_BY_TICKET_BUYER_DESC = '-ticketBuyer';

    public static array $sortArr = [
        self::SORT_BY_ID_ASC,
        self::SORT_BY_ID_DESC,
        self::SORT_BY_STATUS_ASC,
        self::SORT_BY_STATUS_DESC,
        self::SORT_BY_SKU_ASC,
        self::SORT_BY_SKU_DESC,
        self::SORT_BY_WAREHOUSE_ID_ASC,
        self::SORT_BY_WAREHOUSE_ID_DESC,
        self::SORT_BY_TICKET_ID_ASC,
        self::SORT_BY_TICKET_ID_DESC,
        self::SORT_BY_RECEIPT_ID_ASC,
        self::SORT_BY_RECEIPT_ID_DESC,
        self::SORT_BY_CREATED_AT_ASC,
        self::SORT_BY_CREATED_AT_DESC,
        self::SORT_BY_MODIFIED_AT_ASC,
        self::SORT_BY_MODIFIED_AT_DESC,
        self::SORT_BY_CREATED_BY_ASC,
        self::SORT_BY_CREATED_BY_DESC,
        self::SORT_BY_TICKET_BUYER_ASC,
        self::SORT_BY_TICKET_BUYER_DESC,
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
            self::SORT_BY_ID_ASC, self::SORT_BY_ID_DESC => 'return_tasks.id',
            self::SORT_BY_STATUS_ASC, self::SORT_BY_STATUS_DESC => 'return_tasks.status',
            self::SORT_BY_WAREHOUSE_ID_ASC, self::SORT_BY_WAREHOUSE_ID_DESC => 'warehouse_id',
            self::SORT_BY_TICKET_ID_ASC, self::SORT_BY_TICKET_ID_DESC => 'return_tasks.ticket_id',
            self::SORT_BY_RECEIPT_ID_ASC, self::SORT_BY_RECEIPT_ID_DESC => 'return_tasks.receipt_id',
            self::SORT_BY_SKU_ASC, self::SORT_BY_SKU_DESC => 'return_tasks.items_quantity',
            self::SORT_BY_CREATED_AT_ASC, self::SORT_BY_CREATED_AT_DESC => 'return_tasks.created_at',
            self::SORT_BY_MODIFIED_AT_ASC, self::SORT_BY_MODIFIED_AT_DESC => 'return_tasks.updated_at',
            self::SORT_BY_CREATED_BY_ASC, self::SORT_BY_CREATED_BY_DESC => 'return_tasks.created_by',
            self::SORT_BY_TICKET_BUYER_ASC, self::SORT_BY_TICKET_BUYER_DESC => 'ticket_buyer_id',
            default => $value,
        };
    }
}
