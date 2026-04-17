<?php

namespace App\Http\Requests\Api\Warehouse;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;

class WarehouseList extends FormRequest
{
    public const SORT_BY_ID_ASC = 'id';
    public const SORT_BY_ID_DESC = '-id';
    public const SORT_BY_WAREHOUSE_ID_ASC = 'warehouseId';
    public const SORT_BY_WAREHOUSE_ID_DESC = '-warehouseId';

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
            'sort' => ['string', 'in:id,-id,warehouseId,-warehouseId'],
            'search' => ['string', ConstantHelper::INT_MIN_1, ConstantHelper::STRING_MAX_55],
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
     * @param string $value
     * @return string
     */
    public function getFieldName(?string $value):? string
    {
        switch ($value) {
            case self::SORT_BY_ID_ASC:
            case self::SORT_BY_ID_DESC:
                return 'id';
                break;
            case self::SORT_BY_WAREHOUSE_ID_ASC:
            case self::SORT_BY_WAREHOUSE_ID_DESC:
                return 'warehouse_id';
                break;
            default:
                return $value;
                break;
        }
    }
}
