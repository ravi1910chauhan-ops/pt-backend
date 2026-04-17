<?php

namespace App\Http\Requests\Api\Deal;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;

class DealList extends FormRequest
{
    public const SORT_BY_TITLE_ASC = 'title';
    public const SORT_BY_TITLE_DESC = '-title';
    public const SORT_BY_STATUS_ASC = 'status';
    public const SORT_BY_STATUS_DESC = '-status';
    public const SORT_BY_COST_ASC = 'cost';
    public const SORT_BY_COST_DESC = '-cost';
    public const SORT_BY_COMMISSION_ASC = 'commission';
    public const SORT_BY_COMMISSION_DESC = '-commission';
    public const SORT_BY_CREATED_ASC = 'created';
    public const SORT_BY_CREATED_DESC = '-created';

    public static array $sortArr = [
        self::SORT_BY_TITLE_ASC,
        self::SORT_BY_TITLE_DESC,
        self::SORT_BY_STATUS_ASC,
        self::SORT_BY_STATUS_DESC,
        self::SORT_BY_COST_ASC,
        self::SORT_BY_COST_DESC,
        self::SORT_BY_COMMISSION_ASC,
        self::SORT_BY_COMMISSION_DESC,
        self::SORT_BY_CREATED_ASC,
        self::SORT_BY_CREATED_DESC,
    ];

    public function authorize()
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'perPage'        => ['integer', 'max:10000'],
            'page'           => ['integer'],
            'sort'           => ['nullable', 'string', 'in:' . implode(',', self::$sortArr)],
            'search'         => ['nullable', 'string', ConstantHelper::INT_MIN_1, ConstantHelper::STRING_MAX_255],
            'dealIds'        => ['nullable'],
            'status'         => ['nullable', 'integer'],
            'hasCost'        => ['nullable'],
            'hasCommission'  => ['nullable'],
            'location'       => ['nullable', 'string', ConstantHelper::STRING_MAX_255],
            'startDate'      => ['nullable', 'string'],
            'endDate'        => ['nullable', 'string'],
            'store'          => ['nullable'],
            'flag'           => ['nullable', 'string', ConstantHelper::STRING_MAX_255],
            'createdAt'      => ['nullable'],
            'active'         => ['nullable'],
            'onSale'         => ['nullable'],
            'inStore'        => ['nullable'],
        ];
    }

    /**
     * Maps the frontend sort key to the actual DB column
     */
    public function getFieldName(?string $value): ?string
    {
        return match ($value) {
            self::SORT_BY_TITLE_ASC, self::SORT_BY_TITLE_DESC => 'title',
            self::SORT_BY_STATUS_ASC, self::SORT_BY_STATUS_DESC => 'status',
            self::SORT_BY_COST_ASC, self::SORT_BY_COST_DESC => 'cost',
            self::SORT_BY_COMMISSION_ASC, self::SORT_BY_COMMISSION_DESC => 'commission',
            self::SORT_BY_CREATED_ASC, self::SORT_BY_CREATED_DESC => 'created_at',
            default => $value,
        };
    }
}
