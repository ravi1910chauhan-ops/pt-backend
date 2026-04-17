<?php

namespace App\Http\Requests\Api\Search;

use App\Http\Requests\Api\FormRequest;

class GeneralSearch extends FormRequest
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
    public function rules()
    {
        return [
            'perPage' => ['integer', 'nullable', 'max:10000'],
            'page' => ['integer', 'nullable'],
            'search' => ['string', 'required', 'min:2', 'max:255'],
        ];
    }
}
