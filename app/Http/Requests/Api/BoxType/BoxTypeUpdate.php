<?php

namespace App\Http\Requests\Api\BoxType;

use Illuminate\Validation\Rule;

class BoxTypeUpdate extends BoxTypeCreate
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $rules = parent::rules();
        // override rule for name field
        $rules['name'] = [
            'required',
            'string',
            'min:2',
            'max:255',
            Rule::unique('box_types', 'name')->ignore($this->boxType->id, 'id')
        ];
        return $rules;
    }
}
