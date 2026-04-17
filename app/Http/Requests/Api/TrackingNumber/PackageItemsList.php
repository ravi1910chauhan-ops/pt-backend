<?php

namespace App\Http\Requests\Api\TrackingNumber;

use App\Http\Requests\Api\FormRequest;

class PackageItemsList extends FormRequest
{
    public const SORT_BY_TITLE_ASC = 'title';
    public const SORT_BY_TITLE_DESC = '-title';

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
            'sort' => ['string', 'in:title,-title'],
        ];
    }

    /**
     * @param string|null $value
     * @return string|null
     */
    public function getFieldName(?string $value):? string
    {
        switch ($value) {
            case self::SORT_BY_TITLE_ASC:
            case self::SORT_BY_TITLE_DESC:
                return 'title';
                break;
            default:
                return $value;
                break;
        }
    }
}
