<?php

namespace App\Http\Requests\Api\TrackingNumber;

use App\Http\Requests\Api\FormRequest;

class TrackingNumberList extends FormRequest
{
    public const SORT_BY_ID_ASC = 'id';
    public const SORT_BY_ID_DESC = '-id';
    public const SORT_BY_CREATED_AT_ASC = 'createdAt';
    public const SORT_BY_CREATED_AT_DESC = '-createdAt';
    public const SORT_BY_TRACKING_ASC = 'trackingNumber';
    public const SORT_BY_TRACKING_DESC = '-trackingNumber';
    public const SORT_BY_RECEIVED_ASC = 'received';
    public const SORT_BY_RECEIVED_DESC = '-received';
    public const SORT_BY_VERIFIED_ASC = 'verified';
    public const SORT_BY_VERIFIED_DESC = '-verified';
    public const SORT_BY_ERRORS_ASC = 'errors';
    public const SORT_BY_ERRORS_DESC = '-errors';
    public const SORT_BY_REWARD_ASC = 'reward';
    public const SORT_BY_REWARD_DESC = '-reward';
    public const SORT_BY_REJECTED_ASC = 'rejected';
    public const SORT_BY_REJECTED_DESC = '-rejected';
    public const SORT_BY_CREATED_BY_ASC = 'createdBy';
    public const SORT_BY_CREATED_BY_DESC = '-createdBy';

    public static array $sortArr = [
        self::SORT_BY_ID_ASC,
        self::SORT_BY_ID_DESC,
        self::SORT_BY_CREATED_AT_ASC,
        self::SORT_BY_CREATED_AT_DESC,
        self::SORT_BY_TRACKING_ASC,
        self::SORT_BY_TRACKING_DESC,
        self::SORT_BY_RECEIVED_ASC,
        self::SORT_BY_RECEIVED_DESC,
        self::SORT_BY_VERIFIED_ASC,
        self::SORT_BY_VERIFIED_DESC,
        self::SORT_BY_ERRORS_ASC,
        self::SORT_BY_ERRORS_DESC,
        self::SORT_BY_REWARD_ASC,
        self::SORT_BY_REWARD_DESC,
        self::SORT_BY_REJECTED_ASC,
        self::SORT_BY_REJECTED_DESC,
        self::SORT_BY_CREATED_BY_ASC,
        self::SORT_BY_CREATED_BY_DESC,
        'receivedDate',
        '-receivedDate'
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
            'sort' => [
                'string',
                'in:' . implode(',', self::$sortArr)
            ],
            'showAll' => ['boolean', 'nullable'],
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
            self::SORT_BY_CREATED_AT_ASC, self::SORT_BY_CREATED_AT_DESC => 'tracking_numbers.created_at',
            self::SORT_BY_TRACKING_ASC, self::SORT_BY_TRACKING_DESC => 'tracking_number',
            self::SORT_BY_RECEIVED_ASC, self::SORT_BY_RECEIVED_DESC => 'received',
            self::SORT_BY_VERIFIED_ASC, self::SORT_BY_VERIFIED_DESC => 'verified',
            self::SORT_BY_ERRORS_ASC, self::SORT_BY_ERRORS_DESC => 'errors',
            self::SORT_BY_REWARD_ASC, self::SORT_BY_REWARD_DESC => 'reward',
            self::SORT_BY_REJECTED_ASC, self::SORT_BY_REJECTED_DESC => 'rejected',
            self::SORT_BY_CREATED_BY_ASC, self::SORT_BY_CREATED_BY_DESC => 'uid',
            'receivedDate', '-receivedDate' => 'receipts.created_at',
            default => $value,
        };
    }
}
