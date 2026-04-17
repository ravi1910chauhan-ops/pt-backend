<?php

namespace App\Http\Requests\Api\CreditCharge;

use App\Http\Requests\Api\FormRequest;

class CreditChargeList extends FormRequest
{
    public const SORT_BY_ID_ASC = 'id';
    public const SORT_BY_ID_DESC = '-id';
    public const SORT_BY_CREATED_AT_ASC = 'createdAt';
    public const SORT_BY_CREATED_AT_DESC = '-createdAt';
    public const SORT_BY_TYPE_ASC = 'type';
    public const SORT_BY_TYPE_DESC = '-type';
    public const SORT_BY_AMOUNT_ASC = 'amount';
    public const SORT_BY_AMOUNT_DESC = '-amount';
    public const SORT_BY_NOTES_ASC = 'notes';
    public const SORT_BY_NOTES_DESC = '-notes';
    public const SORT_BY_CREATED_BY_ASC = 'createdBy';
    public const SORT_BY_CREATED_BY_DESC = '-createdBy';
    public const SORT_BY_BUYER_ID_ASC = 'buyer';
    public const SORT_BY_BUYER_ID_DESC = '-buyer';

    public static array $sortArr = [
        self::SORT_BY_ID_ASC,
        self::SORT_BY_ID_DESC,
        self::SORT_BY_CREATED_AT_ASC,
        self::SORT_BY_CREATED_AT_DESC,
        self::SORT_BY_TYPE_ASC,
        self::SORT_BY_TYPE_DESC,
        self::SORT_BY_AMOUNT_ASC,
        self::SORT_BY_AMOUNT_DESC,
        self::SORT_BY_NOTES_ASC,
        self::SORT_BY_NOTES_DESC,
        self::SORT_BY_CREATED_BY_ASC,
        self::SORT_BY_CREATED_BY_DESC,
        self::SORT_BY_BUYER_ID_ASC,
        self::SORT_BY_BUYER_ID_DESC,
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
            self::SORT_BY_ID_ASC, self::SORT_BY_ID_DESC => 'credit_charges.id',
            self::SORT_BY_CREATED_AT_ASC, self::SORT_BY_CREATED_AT_DESC => 'credit_charges.created_at',
            self::SORT_BY_TYPE_ASC, self::SORT_BY_TYPE_DESC => 'credit_charges.type',
            self::SORT_BY_AMOUNT_ASC, self::SORT_BY_AMOUNT_DESC => 'credit_charges.amount',
            self::SORT_BY_NOTES_ASC, self::SORT_BY_NOTES_DESC => 'credit_charges.notes',
            self::SORT_BY_CREATED_BY_ASC, self::SORT_BY_CREATED_BY_DESC => 'credit_charges.created_by',
            self::SORT_BY_BUYER_ID_ASC, self::SORT_BY_BUYER_ID_DESC => 'uid',
            default => $value,
        };
    }
}
