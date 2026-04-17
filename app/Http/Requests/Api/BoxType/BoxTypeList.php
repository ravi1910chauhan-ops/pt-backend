<?php

namespace App\Http\Requests\Api\BoxType;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;

class BoxTypeList extends FormRequest
{
    public const SORT_BY_NAME_ASC = 'name';
    public const SORT_BY_NAME_DESC = '-name';
    public const SORT_BY_CREATED_ASC = 'createdAt';
    public const SORT_BY_CREATED_DESC = '-createdAt';

    public static array $sortArr = [
        self::SORT_BY_NAME_ASC,
        self::SORT_BY_NAME_DESC,
        self::SORT_BY_CREATED_ASC,
        self::SORT_BY_CREATED_DESC,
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
            'search' => ['string', ConstantHelper::INT_MIN_1, ConstantHelper::STRING_MAX_255],
        ];
    }

    /**
     * @param string $value
     * @return string
     */
    public function getFieldName(?string $value):? string
    {
        return match ($value) {
            self::SORT_BY_NAME_ASC, self::SORT_BY_NAME_DESC => 'name',
            self::SORT_BY_CREATED_ASC, self::SORT_BY_CREATED_DESC => 'created_at',
            default => $value,
        };
    }
}
