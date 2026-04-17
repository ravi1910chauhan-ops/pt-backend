<?php

namespace App\Http\Requests\Api\Ticket;

use App\Http\Requests\Api\FormRequest;

class TicketList extends FormRequest
{
    public const SORT_BY_ID_ASC = 'id';
    public const SORT_BY_ID_DESC = '-id';
    public const SORT_BY_TITLE_ASC = 'title';
    public const SORT_BY_TITLE_DESC = '-title';
    public const SORT_BY_BUYER_ASC = 'buyer';
    public const SORT_BY_BUYER_DESC = '-buyer';
    public const SORT_BY_PRIORITY_ASC = 'priority';
    public const SORT_BY_PRIORITY_DESC = '-priority';
    public const SORT_BY_STATUS_ASC = 'status';
    public const SORT_BY_STATUS_DESC = '-status';
    public const SORT_BY_CREATED_AT_ASC = 'createdAt';
    public const SORT_BY_CREATED_AT_DESC = '-createdAt';
    public const SORT_BY_MODIFIED_AT_ASC = 'modifiedAt';
    public const SORT_BY_MODIFIED_AT_DESC = '-modifiedAt';
    public const SORT_BY_EMPLOYEE_ASC = 'employee';
    public const SORT_BY_EMPLOYEE_DESC = '-employee';
    public const SORT_BY_LAST_ANSWER_ASC = 'lastMessage';
    public const SORT_BY_LAST_ANSWER_DESC = '-lastMessage';
    public const SORT_BY_TYPE_ASC = 'type';
    public const SORT_BY_TYPE_DESC = '-type';

    public static array $sortArr = [
        self::SORT_BY_ID_ASC,
        self::SORT_BY_ID_DESC,
        self::SORT_BY_TITLE_ASC,
        self::SORT_BY_TITLE_DESC,
        self::SORT_BY_BUYER_ASC,
        self::SORT_BY_BUYER_DESC,
        self::SORT_BY_PRIORITY_ASC,
        self::SORT_BY_PRIORITY_DESC,
        self::SORT_BY_STATUS_ASC,
        self::SORT_BY_STATUS_DESC,
        self::SORT_BY_CREATED_AT_ASC,
        self::SORT_BY_CREATED_AT_DESC,
        self::SORT_BY_MODIFIED_AT_ASC,
        self::SORT_BY_MODIFIED_AT_DESC,
        self::SORT_BY_EMPLOYEE_ASC,
        self::SORT_BY_EMPLOYEE_DESC,
        self::SORT_BY_LAST_ANSWER_ASC,
        self::SORT_BY_LAST_ANSWER_DESC,
        self::SORT_BY_TYPE_ASC,
        self::SORT_BY_TYPE_DESC,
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
            self::SORT_BY_ID_ASC, self::SORT_BY_ID_DESC => 'tickets.id',
            self::SORT_BY_TITLE_ASC, self::SORT_BY_TITLE_DESC => 'tickets.title',
            self::SORT_BY_BUYER_ASC, self::SORT_BY_BUYER_DESC => 'tickets.buyer_id',
            self::SORT_BY_PRIORITY_ASC, self::SORT_BY_PRIORITY_DESC => 'tickets.priority',
            self::SORT_BY_STATUS_ASC, self::SORT_BY_STATUS_DESC => 'tickets.status',
            self::SORT_BY_CREATED_AT_ASC, self::SORT_BY_CREATED_AT_DESC => 'tickets.created_at',
            self::SORT_BY_MODIFIED_AT_ASC, self::SORT_BY_MODIFIED_AT_DESC => 'tickets.updated_at',
            self::SORT_BY_EMPLOYEE_ASC, self::SORT_BY_EMPLOYEE_DESC => 'tickets.employee_id',
            self::SORT_BY_LAST_ANSWER_ASC, self::SORT_BY_LAST_ANSWER_DESC => 'tickets.last_message_role',
            default => $value,
        };
    }
}
