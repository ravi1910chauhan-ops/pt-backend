<?php

namespace App\Http\Requests\Api\SavedReply;

use App\Http\Requests\Api\FormRequest;

class SavedReplyCreate extends FormRequest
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
                'min:1',
                'max:55',
            ],
            'message' => [
                'required',
                'string',
                'min:2',
                'max:1000',
            ],
        ];
    }
}
