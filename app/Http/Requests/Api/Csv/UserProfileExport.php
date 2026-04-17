<?php

namespace App\Http\Requests\Api\Csv;

use App\Http\Requests\Api\User\UserProfileList;

class UserProfileExport extends UserProfileList
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'sort' => ['string', 'in:' . implode(',', self::$sortArr)],
            'search' => ['string', 'nullable'],
            'role' => ['integer', 'nullable', 'exists:roles,id'],
            'userId' => ['integer', 'nullable'],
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
    public function getFieldName(?string $value): ?string
    {
        // Temp workaraound because user export query doesnot have such conditions (and don`t want to duplicate i)
        // https://w3tls.net/aq7NIG80d8b5a466d9e5d5f31a40963162801a.png
        // requires refactoring
        if ($value == self::SORT_BY_STATUS_ASC || $value == self::SORT_BY_STATUS_DESC) {
            return 'status';
        }
        return parent::getFieldName($value);
    }
}
