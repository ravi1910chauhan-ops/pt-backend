<?php

namespace App\Http\Requests\Api\SavedReply;

use App\Http\Requests\Api\FormRequest;

class SavedReplyList extends FormRequest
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
            'perPage' => ['integer', 'max:10000'],
            'page' => ['integer'],
        ];
    }
}
