<?php

namespace App\Http\Requests\Api\BoxType;

use App\Helpers\ConstantHelper;
use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\MinMaxZeroNumber;
use Illuminate\Validation\Rule;

class BoxTypeCreate extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
                Rule::unique('box_types', 'name')
            ],
            'length' => ['bail', 'required', 'numeric',
                new MinMaxZeroNumber(ConstantHelper::DOUBLE_VALUE_001, ConstantHelper::INT_VALUE_400, false)],
            'width' => ['bail', 'required', 'numeric',
                new MinMaxZeroNumber(ConstantHelper::DOUBLE_VALUE_001, ConstantHelper::INT_VALUE_400, false)],
            'height' => ['bail', 'required', 'numeric',
                new MinMaxZeroNumber(ConstantHelper::DOUBLE_VALUE_001, ConstantHelper::INT_VALUE_400, false)],
        ];
    }

    /**
     * @return array
     */
    public function messages(): array
    {
        return [
            'title.unique' => 'Type ' . $this->input('title') . ' has already been taken.'
        ];
    }
}
