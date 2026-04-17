<?php

namespace App\Http\Requests\Api\Sellercloud;

use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\ExistsCommaValueInArray;
use App\Models\Synchronize\SynchronizeLog;

class SynchronizeLogList extends FormRequest
{
    public const SORT_BY_ID_ASC = 'id';
    public const SORT_BY_ID_DESC = '-id';
    public const SORT_BY_CREATED_AT_ASC = 'createdAt';
    public const SORT_BY_CREATED_AT_DESC = '-createdAt';
    public const SORT_BY_STATUS_ASC = 'status';
    public const SORT_BY_STATUS_DESC = '-status';

    public static array $sortArr = [
        self::SORT_BY_ID_ASC,
        self::SORT_BY_ID_DESC,
        self::SORT_BY_CREATED_AT_ASC,
        self::SORT_BY_CREATED_AT_DESC,
        self::SORT_BY_STATUS_ASC,
        self::SORT_BY_STATUS_DESC,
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
            'entityId' => ['integer'],
            'createdAt' => ['string'],
            'entityType' => ['string', new ExistsCommaValueInArray(SynchronizeLog::$entityTypes)],
            'status' => ['string', new ExistsCommaValueInArray(SynchronizeLog::$statuses)],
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
            self::SORT_BY_ID_ASC, self::SORT_BY_ID_DESC => 'synchronize_logs.id',
            self::SORT_BY_CREATED_AT_ASC, self::SORT_BY_CREATED_AT_DESC => 'synchronize_logs.created_at',
            self::SORT_BY_STATUS_ASC, self::SORT_BY_STATUS_DESC => 'synchronize_logs.status',
            default => $value,
        };
    }
}
