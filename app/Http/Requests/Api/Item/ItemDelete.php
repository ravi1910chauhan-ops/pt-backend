<?php

namespace App\Http\Requests\Api\Item;

use App\Http\Requests\Api\FormRequest;
use App\Http\Rules\ItemCanBeDeleted;

class ItemDelete extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer', 'exists:items,id', new ItemCanBeDeleted()],
        ];
    }
}
