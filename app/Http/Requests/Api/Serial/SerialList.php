<?php

namespace App\Http\Requests\Api\Serial;

use App\Http\Requests\Api\FormRequest;

class SerialList extends FormRequest
{
    public const SORT_BY_CREATED_AT_ASC = 'createdAt';
    public const SORT_BY_CREATED_AT_DESC = '-createdAt';
    public const SORT_BY_SERIAL_ASC = 'serial';
    public const SORT_BY_SERIAL_DESC = '-serial';
    public const SORT_BY_SKU_ASC = 'sku';
    public const SORT_BY_SKU_DESC = '-sku';
    public const SORT_BY_RECEIPT_ID_ASC = 'receiptId';
    public const SORT_BY_RECEIPT_ID_DESC = '-receiptId';
    public const SORT_BY_INVOICE_ID_ASC = 'invoiceId';
    public const SORT_BY_INVOICE_ID_DESC = '-invoiceId';
    public const SORT_BY_BUYER_ID_ASC = 'buyerId';
    public const SORT_BY_BUYER_ID_DESC = '-buyerId';

    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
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
            'search' => ['string', 'min:1', 'max:63'],
        ];
    }

    /**
     * @param string $value
     * @return string
     */
    public function getFieldName(?string $value):? string
    {
        switch ($value) {
            case self::SORT_BY_CREATED_AT_ASC:
            case self::SORT_BY_CREATED_AT_DESC:
                return 'created_at';
                break;
            case self::SORT_BY_SERIAL_ASC:
            case self::SORT_BY_SERIAL_DESC:
                return 'serial';
                break;
            case self::SORT_BY_SKU_ASC:
            case self::SORT_BY_SKU_DESC:
                return 'sku';
                break;
            case self::SORT_BY_RECEIPT_ID_ASC:
            case self::SORT_BY_RECEIPT_ID_DESC:
                return 'receipt_id';
                break;
            case self::SORT_BY_INVOICE_ID_ASC:
            case self::SORT_BY_INVOICE_ID_DESC:
                return 'invoice_id';
                break;
            case self::SORT_BY_BUYER_ID_ASC:
            case self::SORT_BY_BUYER_ID_DESC:
                return 'uid';
                break;
            default:
                return $value;
                break;
        }
    }
}
