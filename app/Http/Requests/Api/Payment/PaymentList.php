<?php

namespace App\Http\Requests\Api\Payment;

use App\Http\Requests\Api\FormRequest;

class PaymentList extends FormRequest
{
    public const SORT_BY_CREATED_AT_ASC = 'createdAt';
    public const SORT_BY_CREATED_AT_DESC = '-createdAt';
    public const SORT_BY_ID_ASC = 'id';
    public const SORT_BY_ID_DESC = '-id';
    public const SORT_BY_BUYER_ASC = 'buyer';
    public const SORT_BY_BUYER_DESC = '-buyer';
    public const SORT_BY_STATUS_ASC = 'status';
    public const SORT_BY_STATUS_DESC = '-status';
    public const SORT_BY_TYPE_ASC = 'type';
    public const SORT_BY_TYPE_DESC = '-type';
    public const SORT_BY_PAY_TO_ASC = 'payTo';
    public const SORT_BY_PAY_TO_DESC = '-payTo';
    public const SORT_BY_AMOUNT_ASC = 'amount';
    public const SORT_BY_AMOUNT_DESC = '-amount';
    public const SORT_BY_SENT_ASC = 'sent';
    public const SORT_BY_SENT_DESC = '-sent';
    public const SORT_BY_NOTES_ASC = 'notes';
    public const SORT_BY_NOTES_DESC = '-notes';
    public const SORT_BY_CHECK_NUMBER_ASC = 'checkNumber';
    public const SORT_BY_CHECK_NUMBER_DESC = '-checkNumber';

    public static array $sortArr = [
        self::SORT_BY_CREATED_AT_ASC,
        self::SORT_BY_CREATED_AT_DESC,
        self::SORT_BY_ID_ASC,
        self::SORT_BY_ID_DESC,
        self::SORT_BY_BUYER_ASC,
        self::SORT_BY_BUYER_DESC,
        self::SORT_BY_STATUS_ASC,
        self::SORT_BY_STATUS_DESC,
        self::SORT_BY_AMOUNT_ASC,
        self::SORT_BY_AMOUNT_DESC,
        self::SORT_BY_TYPE_ASC,
        self::SORT_BY_TYPE_DESC,
        self::SORT_BY_PAY_TO_ASC,
        self::SORT_BY_PAY_TO_DESC,
        self::SORT_BY_SENT_ASC,
        self::SORT_BY_SENT_DESC,
        self::SORT_BY_NOTES_ASC,
        self::SORT_BY_NOTES_DESC,
        self::SORT_BY_CHECK_NUMBER_ASC,
        self::SORT_BY_CHECK_NUMBER_DESC,
    ];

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
            'sort' => [
                'string',
                'in:' . implode(',', self::$sortArr)
            ],
            'search' => ['string', 'nullable'],
        ];
    }

    /**
     * @param string|null $value
     * @return string|null
     */
    public function getFieldName(?string $value): ?string
    {
        switch ($value) {
            case self::SORT_BY_CREATED_AT_ASC:
            case self::SORT_BY_CREATED_AT_DESC:
                return 'created_at';
                break;
            case self::SORT_BY_CHECK_NUMBER_ASC:
            case self::SORT_BY_CHECK_NUMBER_DESC:
                return 'check_number';
                break;
            case self::SORT_BY_ID_ASC:
            case self::SORT_BY_ID_DESC:
                return 'id';
                break;
            case self::SORT_BY_BUYER_ASC:
            case self::SORT_BY_BUYER_DESC:
                return 'uid';
                break;
            case self::SORT_BY_STATUS_ASC:
            case self::SORT_BY_STATUS_DESC:
                return 'status';
                break;
            case self::SORT_BY_AMOUNT_ASC:
            case self::SORT_BY_AMOUNT_DESC:
                return 'amount';
                break;
            case self::SORT_BY_NOTES_ASC:
            case self::SORT_BY_NOTES_DESC:
                return 'notes';
                break;
            case self::SORT_BY_SENT_ASC:
            case self::SORT_BY_SENT_DESC:
                return 'sent_at';
                break;
            case self::SORT_BY_TYPE_ASC:
            case self::SORT_BY_TYPE_DESC:
                return 'type';
                break;
            case self::SORT_BY_PAY_TO_ASC:
            case self::SORT_BY_PAY_TO_DESC:
                return 'payto_fullname';
                break;
            default:
                return $value;
                break;
        }
    }
}
