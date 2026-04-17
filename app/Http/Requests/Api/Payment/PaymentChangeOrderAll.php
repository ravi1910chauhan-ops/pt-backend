<?php

namespace App\Http\Requests\Api\Payment;

use App\Http\Requests\Api\FormRequest;
use App\Models\Payment\Payment;

class PaymentChangeOrderAll extends FormRequest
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
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'type' => ['nullable', 'integer', 'in:' . implode(',', Payment::$types)],
            'createdDate' => ['nullable', 'string'],
            'perPage' => ['nullable', 'integer', 'max:10000'],
            'page' => ['nullable', 'integer'],
            'sort' => [
                'nullable',
                'string',
                'in:' . implode(',', self::$sortArr)
            ],
        ];
    }

    /**
     * @param string|null $value
     * @return string|null
     */
    public function getFieldName(?string $value): ?string
    {
        return match ($value) {
            self::SORT_BY_CREATED_AT_ASC, self::SORT_BY_CREATED_AT_DESC => 'created_at',
            self::SORT_BY_CHECK_NUMBER_ASC, self::SORT_BY_CHECK_NUMBER_DESC => 'check_number',
            self::SORT_BY_ID_ASC, self::SORT_BY_ID_DESC => 'id',
            self::SORT_BY_BUYER_ASC, self::SORT_BY_BUYER_DESC => 'uid',
            self::SORT_BY_STATUS_ASC, self::SORT_BY_STATUS_DESC => 'status',
            self::SORT_BY_AMOUNT_ASC, self::SORT_BY_AMOUNT_DESC => 'amount',
            self::SORT_BY_NOTES_ASC, self::SORT_BY_NOTES_DESC => 'notes',
            self::SORT_BY_SENT_ASC, self::SORT_BY_SENT_DESC => 'sent_at',
            self::SORT_BY_TYPE_ASC, self::SORT_BY_TYPE_DESC => 'type',
            self::SORT_BY_PAY_TO_ASC, self::SORT_BY_PAY_TO_DESC => 'payto_fullname',
            default => $value,
        };
    }
}
