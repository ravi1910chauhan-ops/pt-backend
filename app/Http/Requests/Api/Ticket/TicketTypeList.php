<?php

namespace App\Http\Requests\Api\Ticket;

use App\Http\Requests\Api\FormRequest;

class TicketTypeList extends FormRequest
{
    public const SORT_BY_ID_ASC = 'id';
    public const SORT_BY_ID_DESC = '-id';
    public const SORT_BY_TITLE_ASC = 'title';
    public const SORT_BY_TITLE_DESC = '-title';
    public const SORT_BY_CREATED_AT_ASC = 'createdAt';
    public const SORT_BY_CREATED_AT_DESC = '-createdAt';

    public static array $sortArr = [
        self::SORT_BY_ID_ASC,
        self::SORT_BY_ID_DESC,
        self::SORT_BY_TITLE_ASC,
        self::SORT_BY_TITLE_DESC,
        self::SORT_BY_CREATED_AT_ASC,
        self::SORT_BY_CREATED_AT_DESC,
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
            self::SORT_BY_ID_ASC, self::SORT_BY_ID_DESC => 'id',
            self::SORT_BY_CREATED_AT_ASC, self::SORT_BY_CREATED_AT_DESC => 'created_at',
            self::SORT_BY_TITLE_ASC, self::SORT_BY_TITLE_DESC => 'title',
            default => $value,
        };
    }
}
