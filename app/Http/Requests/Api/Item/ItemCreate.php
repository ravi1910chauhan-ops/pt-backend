<?php

namespace App\Http\Requests\Api\Item;

use App\Exceptions\MessagesList;
use App\Http\Requests\Api\FormRequest;
use App\Helpers\ConstantHelper;
use App\Validators\ErrorList;

class ItemCreate extends FormRequest
{
    /**
     * @return bool
     */
    public function authorize(): bool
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
            'upc' => ['string', 'nullable', 'digits_between:11,15', 'unique:items,upc'],
            'title' => ['required', 'string', 'max:255'],
            'sku' => ['required', 'string', 'regex:'.ConstantHelper::SKU_PATTERN,
                'max:40', 'unique:items,sku'],
            'cost' => ['numeric', 'nullable', ConstantHelper::DOUBLE_MIN_001, ConstantHelper::NUMERIC_MAX_MILLION],
        ];
    }

    /**
     * @return array
     */
    public function messages(): array
    {
        return [
            'sku.regex' => MessagesList::SKU_REGEX,
            'upc.unique' => ErrorList::createErrorMessage(
                ErrorList::UNIQUE_INVALID,
                [
                    'value' => $this->upc,
                    'attribute' => 'Upc',
                ],
                'upc'
            ),
        ];
    }
}
