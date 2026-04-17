<?php

namespace App\Http\Requests\Api\User;

use App\Http\Requests\Api\FormRequest;

class UserProfileList extends FormRequest
{
    public const SORT_BY_CRETED_AT_ASC = 'createdAt';
    public const SORT_BY_CRETED_AT_DESC = '-createdAt';
    public const SORT_BY_ID_ASC = 'userId';
    public const SORT_BY_ID_DESC = '-userId';
    public const SORT_BY_NAME_ASC = 'firstName';
    public const SORT_BY_NAME_DESC = '-firstName';
    public const SORT_BY_ROLE_ASC = 'role';
    public const SORT_BY_ROLE_DESC = '-role';
    public const SORT_BY_STATUS_ASC = 'status';
    public const SORT_BY_STATUS_DESC = '-status';
    public const SORT_BY_EMAIL_NOTIFICATIONS_ASC = 'notificationsReceiving';
    public const SORT_BY_EMAIL_NOTIFICATIONS_DESC = '-notificationsReceiving';
    public const SORT_BY_BUSINESS_NAME_ASC = 'businessName';
    public const SORT_BY_BUSINESS_NAME_DESC = '-businessName';
    public const SORT_BY_BALANCE_ASC = 'balance';
    public const SORT_BY_BALANCE_DESC = '-balance';

    public static array $sortArr = [
        self::SORT_BY_CRETED_AT_ASC,
        self::SORT_BY_CRETED_AT_DESC,
        self::SORT_BY_ID_ASC,
        self::SORT_BY_ID_DESC,
        self::SORT_BY_NAME_ASC,
        self::SORT_BY_NAME_DESC,
        self::SORT_BY_ROLE_ASC,
        self::SORT_BY_ROLE_DESC,
        self::SORT_BY_STATUS_ASC,
        self::SORT_BY_STATUS_DESC,
        self::SORT_BY_EMAIL_NOTIFICATIONS_ASC,
        self::SORT_BY_EMAIL_NOTIFICATIONS_DESC,
        self::SORT_BY_BUSINESS_NAME_ASC,
        self::SORT_BY_BUSINESS_NAME_DESC,
        self::SORT_BY_BALANCE_ASC,
        self::SORT_BY_BALANCE_DESC,
    ];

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
            'search' => ['string', 'nullable'],
            'role' => ['string', 'nullable'],
            'userId' => ['integer', 'nullable'],
            'wholesaler' => ['bool', 'nullable'],
        ];
    }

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
     * @param string|null $value
     * @return string|null
     */
    public function getFieldName(?string $value):? string
    {
        return match ($value) {
            self::SORT_BY_CRETED_AT_ASC, self::SORT_BY_CRETED_AT_DESC => 'users.created_at',
            self::SORT_BY_ID_ASC, self::SORT_BY_ID_DESC => 'users.uid',
            self::SORT_BY_NAME_ASC, self::SORT_BY_NAME_DESC => 'first_name',
            self::SORT_BY_ROLE_ASC, self::SORT_BY_ROLE_DESC => 'users.role_id',
            self::SORT_BY_STATUS_ASC, self::SORT_BY_STATUS_DESC => 'disabled',
            self::SORT_BY_EMAIL_NOTIFICATIONS_ASC, self::SORT_BY_EMAIL_NOTIFICATIONS_DESC => 'notifications_receiving',
            self::SORT_BY_BUSINESS_NAME_ASC, self::SORT_BY_BUSINESS_NAME_DESC => 'business_name',
            self::SORT_BY_BALANCE_ASC, self::SORT_BY_BALANCE_DESC => 'users.balance',
            default => $value,
        };
    }
}
