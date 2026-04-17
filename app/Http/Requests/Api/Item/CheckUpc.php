<?php

namespace App\Http\Requests\Api\Item;

use App\Http\Requests\Api\FormRequest;

class CheckUpc extends FormRequest
{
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
            'upc' => ['required', 'numeric', 'digits_between:11,15'],
            'withImage' => ['bool', 'nullable'],
            'generateSku' => ['bool', 'nullable'],
        ];
    }
}
